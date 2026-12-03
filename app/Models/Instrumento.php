<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Instrumento extends Model
{
    public const ESTADOS = ['novo' => 'Novo', 'usado' => 'Usado'];

    public const ORDENS = [
        'recentes'   => ['created_at', 'desc', 'Mais recentes'],
        'nome_asc'   => ['nome', 'asc', 'Nome A–Z'],
        'nome_desc'  => ['nome', 'desc', 'Nome Z–A'],
        'preco_asc'  => ['preco', 'asc', 'Preço mais baixo'],
        'preco_desc' => ['preco', 'desc', 'Preço mais alto'],
    ];

    protected $fillable = [
        'categoria_id', 'nome', 'marca', 'modelo', 'descricao',
        'preco', 'stock', 'estado', 'imagem_url',
    ];

    protected $casts = ['preco' => 'decimal:2'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function favoritadoPor(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoritos')->withTimestamps();
    }

    public function scopePesquisar(Builder $query, ?string $termo): Builder
    {
        return $query->when($termo, function (Builder $q) use ($termo) {
            $q->where(function (Builder $w) use ($termo) {
                $w->where('nome', 'like', "%{$termo}%")
                  ->orWhere('marca', 'like', "%{$termo}%")
                  ->orWhere('modelo', 'like', "%{$termo}%");
            });
        });
    }

    public function getPrecoFormatadoAttribute(): string
    {
        return number_format((float) $this->preco, 2, ',', '.') . ' €';
    }
}
