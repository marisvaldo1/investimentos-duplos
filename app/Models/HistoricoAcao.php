<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricoAcao extends Model
{
    protected $table = 'historico_acoes';
    protected $fillable = ['usuario_id', 'acao', 'modulo', 'detalhes', 'ip'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
