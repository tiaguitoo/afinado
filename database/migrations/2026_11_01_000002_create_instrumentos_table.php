<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instrumentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('nome', 120);
            $table->string('marca', 80);
            $table->string('modelo', 80)->nullable();
            $table->text('descricao');
            $table->decimal('preco', 8, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->enum('estado', ['novo', 'usado'])->default('novo');
            $table->string('imagem_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instrumentos');
    }
};
