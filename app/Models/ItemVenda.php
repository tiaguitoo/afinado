<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemVenda extends Model
{
    protected $table = 'itens_venda';

    protected $fillable = ['venda_id', 'instrumento_id', 'nome', 'quantidade', 'preco_unitario'];

    protected $casts = ['preco_unitario' => 'decimal:2'];

    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class);
    }

    public function instrumento(): BelongsTo
    {
        return $this->belongsTo(Instrumento::class);
    }

    public function getPrecoUnitarioFormatadoAttribute(): string
    {
        return number_format((float) $this->preco_unitario, 2, ',', '.') . ' €';
    }

    public function getSubtotalFormatadoAttribute(): string
    {
        return number_format((float) $this->preco_unitario * $this->quantidade, 2, ',', '.') . ' €';
    }
}
