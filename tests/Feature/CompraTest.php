<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Instrumento;
use App\Models\ItemVenda;
use App\Models\User;
use App\Models\Venda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function instrumento(int $stock = 5, float $preco = 129.90): Instrumento
    {
        $categoria = Categoria::firstOrCreate(['nome' => 'Guitarras e baixos']);

        return Instrumento::create([
            'categoria_id' => $categoria->id,
            'nome' => 'Yamaha C40',
            'marca' => 'Yamaha',
            'modelo' => 'C40',
            'descricao' => 'Guitarra clássica de tamanho inteiro para as primeiras aulas.',
            'preco' => $preco,
            'stock' => $stock,
            'estado' => 'novo',
        ]);
    }

    private function cliente(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_compra_abate_o_stock_e_regista_a_venda(): void
    {
        $instrumento = $this->instrumento(stock: 5, preco: 129.90);
        $cliente = $this->cliente();

        $this->actingAs($cliente)
            ->post(route('compras.store', $instrumento), ['quantidade' => 2])
            ->assertRedirect(route('compras.index'))
            ->assertSessionHas('sucesso');

        $this->assertSame(3, $instrumento->fresh()->stock);

        $venda = Venda::firstOrFail();
        $this->assertSame($cliente->id, $venda->user_id);
        $this->assertSame('259.80', $venda->total);

        $item = $venda->itens()->firstOrFail();
        $this->assertSame($instrumento->id, $item->instrumento_id);
        $this->assertSame('Yamaha C40', $item->nome);
        $this->assertSame(2, $item->quantidade);
        $this->assertSame('129.90', $item->preco_unitario);
    }

    public function test_comprar_a_ultima_unidade_deixa_o_stock_a_zero(): void
    {
        $instrumento = $this->instrumento(stock: 1);

        $this->actingAs($this->cliente())
            ->post(route('compras.store', $instrumento), ['quantidade' => 1])
            ->assertSessionHas('sucesso');

        $this->assertSame(0, $instrumento->fresh()->stock);
    }

    public function test_nao_se_pode_comprar_mais_do_que_o_stock(): void
    {
        $instrumento = $this->instrumento(stock: 2);

        $this->actingAs($this->cliente())
            ->from(route('instrumentos.show', $instrumento))
            ->post(route('compras.store', $instrumento), ['quantidade' => 3])
            ->assertRedirect(route('instrumentos.show', $instrumento))
            ->assertSessionHas('erro');

        $this->assertSame(2, $instrumento->fresh()->stock);
        $this->assertSame(0, Venda::count());
        $this->assertSame(0, ItemVenda::count());
    }

    public function test_nao_se_pode_comprar_um_instrumento_esgotado(): void
    {
        $instrumento = $this->instrumento(stock: 0);

        $this->actingAs($this->cliente())
            ->post(route('compras.store', $instrumento), ['quantidade' => 1])
            ->assertSessionHas('erro', 'Este instrumento esgotou.');

        $this->assertSame(0, $instrumento->fresh()->stock);
        $this->assertSame(0, Venda::count());
    }

    public function test_stock_nunca_fica_negativo_com_compras_seguidas(): void
    {
        $instrumento = $this->instrumento(stock: 3);
        $cliente = $this->cliente();

        $this->actingAs($cliente)->post(route('compras.store', $instrumento), ['quantidade' => 2]);
        $this->actingAs($cliente)->post(route('compras.store', $instrumento), ['quantidade' => 2])
            ->assertSessionHas('erro');

        $this->assertSame(1, $instrumento->fresh()->stock);
        $this->assertSame(1, Venda::count());
    }

    public function test_quantidade_invalida_e_rejeitada_com_mensagem(): void
    {
        $instrumento = $this->instrumento(stock: 50);
        $cliente = $this->cliente();

        foreach ([0, 11, -1, 'abc', ''] as $invalida) {
            $this->actingAs($cliente)
                ->post(route('compras.store', $instrumento), ['quantidade' => $invalida])
                ->assertSessionHasErrors('quantidade');
        }

        $this->assertSame(50, $instrumento->fresh()->stock);
        $this->assertSame(0, Venda::count());
    }

    public function test_visitante_e_enviado_para_o_login(): void
    {
        $instrumento = $this->instrumento();

        $this->post(route('compras.store', $instrumento), ['quantidade' => 1])
            ->assertRedirect(route('login'));
        $this->get(route('compras.index'))->assertRedirect(route('login'));

        $this->assertSame(5, $instrumento->fresh()->stock);
    }

    public function test_administrador_nao_pode_comprar(): void
    {
        $instrumento = $this->instrumento();

        $this->actingAs($this->admin())
            ->post(route('compras.store', $instrumento), ['quantidade' => 1])
            ->assertForbidden();

        $this->assertSame(5, $instrumento->fresh()->stock);
        $this->assertSame(0, Venda::count());
    }

    public function test_cliente_so_ve_as_suas_compras(): void
    {
        $instrumento = $this->instrumento(stock: 10);
        $ana = User::factory()->create(['name' => 'Ana Cliente', 'is_admin' => false]);
        $rui = User::factory()->create(['name' => 'Rui Cliente', 'is_admin' => false]);

        $this->actingAs($ana)->post(route('compras.store', $instrumento), ['quantidade' => 1]);
        $this->actingAs($rui)->post(route('compras.store', $instrumento), ['quantidade' => 3]);

        $this->flushSession(); 

        $resposta = $this->actingAs($ana)->get(route('compras.index'))->assertOk();
        $resposta->assertSee('<p>1 compra</p>', false);
        $resposta->assertSee('129,90 €');
        $resposta->assertDontSee('389,70 €'); 
        $this->assertSame(1, $ana->vendas()->count());
        $this->assertSame(1, $rui->vendas()->count());
    }

    public function test_pagina_compras_vazia_tem_orientacao(): void
    {
        $this->actingAs($this->cliente())->get(route('compras.index'))
            ->assertOk()->assertSee('Ainda não fez nenhuma compra');
    }

    public function test_administrador_ve_todas_as_vendas_e_cliente_nao(): void
    {
        $instrumento = $this->instrumento(stock: 10);
        $cliente = User::factory()->create(['name' => 'Ana Cliente', 'is_admin' => false]);
        $this->actingAs($cliente)->post(route('compras.store', $instrumento), ['quantidade' => 2]);

        $this->actingAs($this->admin())->get(route('admin.vendas.index'))
            ->assertOk()->assertSee('Ana Cliente')->assertSee('2 × Yamaha C40');

        $this->actingAs($cliente)->get(route('admin.vendas.index'))->assertForbidden();
    }

    public function test_visitante_nao_acede_as_vendas_do_administrador(): void
    {
        $this->get(route('admin.vendas.index'))->assertRedirect(route('login'));
    }

    public function test_detalhe_mostra_botao_de_comprar_conforme_o_tipo_de_utilizador(): void
    {
        $instrumento = $this->instrumento(stock: 4);

        $this->get(route('instrumentos.show', $instrumento))->assertSee('Entrar para comprar');

        $this->actingAs($this->cliente())->get(route('instrumentos.show', $instrumento))
            ->assertSee('Comprar')->assertSee('name="quantidade"', false);

        $this->actingAs($this->admin())->get(route('instrumentos.show', $instrumento))
            ->assertDontSee('name="quantidade"', false)->assertSee('Editar');
    }

    public function test_instrumento_esgotado_nao_tem_botao_de_comprar(): void
    {
        $instrumento = $this->instrumento(stock: 0);

        $this->actingAs($this->cliente())->get(route('instrumentos.show', $instrumento))
            ->assertSee('Esgotado')->assertDontSee('name="quantidade"', false);
    }

    public function test_eliminar_instrumento_mantem_o_historico_da_compra(): void
    {
        $instrumento = $this->instrumento(stock: 5);
        $cliente = $this->cliente();
        $this->actingAs($cliente)->post(route('compras.store', $instrumento), ['quantidade' => 1]);

        $this->actingAs($this->admin())
            ->delete(route('admin.instrumentos.destroy', $instrumento))
            ->assertRedirect();

        $item = ItemVenda::firstOrFail();
        $this->assertNull($item->instrumento_id);
        $this->assertSame('Yamaha C40', $item->nome);

        $this->actingAs($cliente)->get(route('compras.index'))
            ->assertOk()->assertSee('já não está à venda');
    }

    public function test_voltar_a_correr_o_seeder_nao_repoe_o_stock(): void
    {
        $this->seed();

        $instrumento = Instrumento::where('marca', 'Yamaha')->where('modelo', 'C40')->firstOrFail();
        $stockInicial = $instrumento->stock;

        $this->actingAs(User::where('email', 'cliente@afinado.test')->firstOrFail())
            ->post(route('compras.store', $instrumento), ['quantidade' => 2]);
        $this->assertSame($stockInicial - 2, $instrumento->fresh()->stock);

        $this->seed(); 

        $this->assertSame($stockInicial - 2, $instrumento->fresh()->stock);
        $this->assertSame(20, Instrumento::count());
        $this->assertSame(1, Venda::count());
    }
}
