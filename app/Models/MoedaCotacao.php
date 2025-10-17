<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MoedaCotacao extends Model
{
    use SoftDeletes;

    protected $table = 'moedas_cotacao';

    protected $fillable = [
        'simbolo',
        'nome',
        'preco_atual',
        'variacao_24h',
        'volume_24h',
        'market_cap',
        'ativo',
        'ultima_atualizacao'
    ];

    protected $casts = [
        'preco_atual' => 'decimal:8',
        'variacao_24h' => 'decimal:2',
        'volume_24h' => 'decimal:2',
        'market_cap' => 'decimal:2',
        'ativo' => 'boolean',
        'ultima_atualizacao' => 'datetime'
    ];

    /**
     * Scope para retornar apenas moedas ativas
     */
    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Formata o preço com o símbolo da moeda
     */
    public function getPrecoFormatadoAttribute()
    {
        return '$' . number_format($this->preco_atual, 2, ',', '.');
    }

    /**
     * Formata a variação com sinal e cor
     */
    public function getVariacaoFormatadaAttribute()
    {
        $sinal = $this->variacao_24h >= 0 ? '+' : '';
        return $sinal . number_format($this->variacao_24h, 2, ',', '.') . '%';
    }

    /**
     * Retorna se a variação é positiva
     */
    public function getVariacaoPositivaAttribute()
    {
        return $this->variacao_24h >= 0;
    }
}
