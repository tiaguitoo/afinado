<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Instrumento;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@afinado.test'], [
            'name' => 'Administrador', 'password' => 'admin1234', 'is_admin' => true,
        ]);
        User::updateOrCreate(['email' => 'cliente@afinado.test'], [
            'name' => 'Cliente de Teste', 'password' => 'cliente1234', 'is_admin' => false,
        ]);

        $catalogo = [
            ['Guitarras e baixos', 'Clássicas, elétricas e baixos para quem está a começar ou já toca em palco.', [
                ['Yamaha', 'C40', 'Guitarra clássica 4/4', 139.00, 12, 'novo', 'Guitarra clássica de tamanho inteiro, com cordas de nylon e braço confortável. Uma escolha segura para as primeiras aulas.'],
                ['Fender', 'Player Stratocaster', 'Guitarra elétrica Stratocaster', 729.00, 4, 'novo', 'Guitarra elétrica com três pastilhas single-coil e o som brilhante que definiu o estilo. Pronta para o palco e para o estúdio.'],
                ['Ibanez', 'GSR200', 'Baixo elétrico 4 cordas', 319.00, 6, 'novo', 'Baixo elétrico de quatro cordas, leve e com braço fino. Fácil de tocar durante horas.'],
                ['Epiphone', 'Les Paul Special II', 'Guitarra elétrica usada', 189.00, 1, 'usado', 'Guitarra elétrica em bom estado, com pequenas marcas de uso no corpo. Revista e afinada na nossa oficina.'],
            ]],
            ['Teclas e pianos', 'Pianos digitais, teclados e sintetizadores para estudar em casa ou tocar ao vivo.', [
                ['Yamaha', 'P-45', 'Piano digital 88 teclas', 499.00, 5, 'novo', 'Piano digital com 88 teclas de peso graduado. Compacto, com som limpo e ótimo para estudar.'],
                ['Roland', 'FP-10', 'Piano digital portátil', 579.00, 3, 'novo', 'Piano digital portátil com resposta de teclas realista. Liga-se facilmente a tablets e computadores.'],
                ['Casio', 'CT-S300', 'Teclado 61 teclas', 129.00, 10, 'novo', 'Teclado de 61 teclas com vários timbres e ritmos. Leve e acessível para iniciantes.'],
                ['Korg', 'B2', 'Piano digital usado', 329.00, 1, 'usado', 'Piano digital de linhas simples e som limpo. Utilizado em casa, em muito bom estado.'],
            ]],
            ['Bateria e percussão', 'Baterias, pratos e percussão para dar ritmo a qualquer banda.', [
                ['Pearl', 'Roadshow', 'Bateria acústica completa', 549.00, 2, 'novo', 'Conjunto completo para quem quer começar a tocar bateria, com ferragens e banco incluídos.'],
                ['Zildjian', 'A Custom Hi-Hat 14"', 'Par de pratos de choque', 399.00, 3, 'novo', 'Par de pratos de choque com brilho e resposta rápida. Um clássico em estúdio e no palco.'],
                ['Meinl', 'Headliner Cajón', 'Cajón em madeira', 89.00, 8, 'novo', 'Cajón em madeira, fácil de transportar. Dá corpo a sessões acústicas sem precisar de bateria.'],
                ['Yamaha', 'Stage Custom Birch', 'Bateria acústica usada', 650.00, 1, 'usado', 'Bateria acústica em bom estado, com peles recentes. Vendida sem pratos.'],
            ]],
            ['Sopros', 'Flautas, saxofones e metais, de instrumentos de estudo a modelos de orquestra.', [
                ['Yamaha', 'YAS-280', 'Saxofone alto', 1390.00, 2, 'novo', 'Saxofone alto pensado para estudantes, com afinação estável e resposta fácil.'],
                ['Yamaha', 'YFL-222', 'Flauta transversal', 790.00, 3, 'novo', 'Flauta transversal de estudo, com mecanismo suave e som equilibrado.'],
                ['Yamaha', 'YRS-24B', 'Flauta de bisel', 12.50, 40, 'novo', 'Flauta de bisel em plástico, resistente e fácil de limpar. A escolha habitual nas escolas.'],
                ['Yamaha', 'YTR-2330', 'Trompete usado', 690.00, 1, 'usado', 'Trompete em bom estado de conservação, revisto e com bocal incluído.'],
            ]],
            ['Cordas e ukuleles', 'Violinos, violoncelos, ukuleles e outros instrumentos de cordas.', [
                ['Stentor', 'Student I', 'Violino 4/4 com arco e estojo', 149.00, 7, 'novo', 'Violino de estudo completo, com arco, estojo e breu. Pronto a tocar.'],
                ['Stentor', 'Student II', 'Violoncelo 4/4', 699.00, 2, 'novo', 'Violoncelo de estudo com tampo em abeto, entregue com arco e bolsa.'],
                ['Kala', 'KA-15S', 'Ukulele soprano', 59.00, 15, 'novo', 'Ukulele soprano leve e simpático, ótimo para aprender os primeiros acordes.'],
                ['Stagg', 'M20', 'Bandolim usado', 95.00, 1, 'usado', 'Bandolim em bom estado, com cordas novas e pequena marca no verniz.'],
            ]],
        ];

        foreach ($catalogo as [$nome, $descricao, $instrumentos]) {
            $categoria = Categoria::updateOrCreate(['nome' => $nome], ['descricao' => $descricao]);

            foreach ($instrumentos as [$marca, $modelo, $titulo, $preco, $stock, $estado, $texto]) {
                $dados = [
                    'categoria_id' => $categoria->id,
                    'nome' => "{$marca} {$modelo}",
                    'descricao' => "{$titulo}. {$texto}",
                    'preco' => $preco,
                    'stock' => $stock,
                    'estado' => $estado,
                ];

                $foto = $this->procurarFoto(Str::slug("{$marca} {$modelo}")) ?? $this->procurarFoto(Str::slug($nome));
                if ($foto) {
                    $dados['imagem_url'] = $foto;
                }

                $instrumento = Instrumento::firstOrNew(['marca' => $marca, 'modelo' => $modelo]);

                if ($instrumento->exists) {
                    $dados = isset($dados['imagem_url']) ? ['imagem_url' => $dados['imagem_url']] : [];
                }

                $instrumento->fill($dados)->save();
            }
        }
    }

    private function procurarFoto(string $slug): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extensao) {
            if (file_exists(public_path("img/fotos/{$slug}.{$extensao}"))) {
                return "/img/fotos/{$slug}.{$extensao}";
            }
        }

        return null;
    }
}
