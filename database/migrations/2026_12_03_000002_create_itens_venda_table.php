<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itens_venda', function (Blueprint $table) {
            $table->id();

            $table->foreignId('venda_id')->constrained('vendas')->cascadeOnDelete();

            $table->foreignId('instrumento_id')->nullable()->constrained('instrumentos')->nullOnDelete();
            $table->string('nome', 120);                 
            $table->unsignedInteger('quantidade');
            $table->decimal('preco_unitario', 8, 2);     
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_venda');
    }
};
