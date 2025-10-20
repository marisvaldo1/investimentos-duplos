<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ExclusaoLogica; // Importar a trait de exclusão lógica

class Investimento extends Model
{
    use HasFactory, ExclusaoLogica; // Usar a trait

    protected $table = 'investimentos'; // Certifica que o nome da tabela está correto

    protected $fillable = [
        'ativo',
        'tipo',
        'cotacao_atual',
        'abertura',
        'tae',
        'strike',
        'distancia',
        'prazo',
        'cripto',
        'premio_cripto',
        'premio_usd',
        'resultado_percentual',
        'data_exercicio',
        'dias_exercicio',
        'exercido',
        'usuario_id',
        // Campos de exclusão lógica (gerenciados pela trait)
        // 'excluido',
        // 'data_exclusao',
        // 'usuario_exclusao_id',
    ];

    protected $casts = [
        'cotacao_atual' => 'decimal:8',
        'abertura' => 'decimal:8',
        'tae' => 'decimal:8',
        'strike' => 'decimal:8',
        'distancia' => 'decimal:8',
        'cripto' => 'decimal:8',
        'premio_cripto' => 'decimal:8',
        'premio_usd' => 'decimal:8',
        'resultado_percentual' => 'decimal:8',
        'exercido' => 'boolean',
        'data_exercicio' => 'date',
        'excluido' => 'boolean', // Mantenha este cast para a trait
        'data_exclusao' => 'datetime', // Mantenha este cast para a trait
    ];

    // Relacionamento com o usuário que criou o investimento
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relacionamento com o usuário que realizou a exclusão (se houver)
    public function usuarioExclusao()
    {
        return $this->belongsTo(Usuario::class, 'usuario_exclusao_id');
    }
}
