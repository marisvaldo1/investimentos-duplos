<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrupoUsuario extends Model
{
    use SoftDeletes;

    protected $table = 'grupos_usuarios';
    protected $fillable = ['nome', 'descricao', 'ativo'];

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'usuarios_grupos');
    }

    public function permissoes(): HasMany
    {
        return $this->hasMany(Permissao::class, 'grupo_id');
    }
}
