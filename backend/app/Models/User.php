<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable // Agora usando o nome padrão User
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'ip_ultimo_acesso',
        'data_ultimo_login',
        'logado_atualmente',
        'excluido',
        'data_exclusao',
        'user_exclusao_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        // Adicione 'senha' se você usou esse nome de coluna
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'data_ultimo_login' => 'datetime',
        'data_exclusao' => 'datetime',
        'excluido' => 'boolean',
        'logado_atualmente' => 'boolean',
    ];

    // Relacionamentos:
    public function investimentos(): HasMany
    {
        return $this->hasMany(Investimento::class, 'user_id');
    }

    public function grupos(): BelongsToMany
    {
        return $this->belongsToMany(GrupoUsuario::class, 'usuarios_grupos', 'usuario_id', 'grupo_id');
    }

    public function historicoAcoes(): HasMany
    {
        return $this->hasMany(HistoricoAcao::class, 'user_id');
    }

    public function usuarioExclusao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_exclusao_id');
    }
}
