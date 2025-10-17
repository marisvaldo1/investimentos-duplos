<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permissao extends Model
{
    use SoftDeletes;

    protected $table = 'permissoes';
    protected $fillable = ['nome', 'descricao', 'grupo_id', 'ativo'];

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(GrupoUsuario::class, 'grupo_id');
    }
}
