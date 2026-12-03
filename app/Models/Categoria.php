<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = ['nome', 'descricao'];

    public function instrumentos(): HasMany
    {
        return $this->hasMany(Instrumento::class);
    }

    public function getIlustracaoAttribute(): string
    {
        $nome = mb_strtolower($this->nome);
        $mapa = ['guitarr' => 'guitarra', 'baixo' => 'guitarra', 'tecla' => 'teclas', 'piano' => 'teclas',
                 'bateria' => 'bateria', 'percuss' => 'bateria', 'sopro' => 'sopro', 'corda' => 'cordas', 'ukulele' => 'cordas'];
        foreach ($mapa as $palavra => $ficheiro) {
            if (str_contains($nome, $palavra)) {
                return $ficheiro;
            }
        }
        return 'generico';
    }

    public function getTomAttribute(): int
    {
        return $this->id % 5;
    }
}
