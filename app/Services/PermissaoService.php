<?php

namespace App\Services;

use App\Models\User;
use App\Models\GrupoUsuario;
use App\Models\Permissao;
use Illuminate\Support\Facades\Cache;

class PermissaoService
{
    /**
     * Tempo de cache das permissões em minutos
     */
    private const CACHE_TTL = 60;

    /**
     * Verifica se o usuário tem permissão para determinada ação em uma tabela
     *
     * @param int $usuarioId ID do usuário
     * @param string $tabela Nome da tabela (ex: 'investimentos', 'usuarios')
     * @param string $acao Ação (ex: 'criar', 'editar', 'excluir', 'visualizar')
     * @return bool
     */
    public function verificarPermissao(int $usuarioId, string $tabela, string $acao): bool
    {
        // Se é admin, tem todas as permissões
        if ($this->ehAdmin($usuarioId)) {
            return true;
        }

        // Buscar permissões do cache
        $permissoes = $this->obterPermissoesUsuario($usuarioId);

        // Verificar se existe a permissão específica
        $nomePermissao = "{$acao}_{$tabela}"; // Ex: editar_investimentos
        
        return in_array($nomePermissao, $permissoes);
    }

    /**
     * Verifica se o usuário é administrador
     *
     * @param int|User $usuario ID do usuário ou instância do User
     * @return bool
     */
    public function ehAdmin($usuario): bool
    {
        $usuarioId = $usuario instanceof User ? $usuario->id : $usuario;

        $cacheKey = "usuario_{$usuarioId}_is_admin";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($usuarioId) {
            $user = User::with('grupos')->find($usuarioId);
            
            if (!$user) {
                return false;
            }

            return $user->grupos()
                ->where('nome', 'Administrador')
                ->exists();
        });
    }

    /**
     * Obtém todas as permissões de um usuário (com cache)
     *
     * @param int $usuarioId
     * @return array Array com nomes das permissões
     */
    public function obterPermissoesUsuario(int $usuarioId): array
    {
        $cacheKey = "usuario_{$usuarioId}_permissoes";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($usuarioId) {
            $user = User::with('grupos.permissoes')->find($usuarioId);

            if (!$user) {
                return [];
            }

            $permissoes = [];

            foreach ($user->grupos as $grupo) {
                foreach ($grupo->permissoes as $permissao) {
                    if ($permissao->ativo) {
                        $permissoes[] = $permissao->nome;
                    }
                }
            }

            return array_unique($permissoes);
        });
    }

    /**
     * Obtém os grupos de um usuário
     *
     * @param int $usuarioId
     * @return array Array com IDs e nomes dos grupos
     */
    public function obterGruposUsuario(int $usuarioId): array
    {
        $cacheKey = "usuario_{$usuarioId}_grupos";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($usuarioId) {
            $user = User::with('grupos')->find($usuarioId);

            if (!$user) {
                return [];
            }

            return $user->grupos->map(function ($grupo) {
                return [
                    'id' => $grupo->id,
                    'nome' => $grupo->nome,
                    'descricao' => $grupo->descricao,
                ];
            })->toArray();
        });
    }

    /**
     * Limpa o cache de permissões de um usuário
     *
     * @param int $usuarioId
     * @return void
     */
    public function limparCachePermissoes(int $usuarioId): void
    {
        Cache::forget("usuario_{$usuarioId}_permissoes");
        Cache::forget("usuario_{$usuarioId}_is_admin");
        Cache::forget("usuario_{$usuarioId}_grupos");
    }

    /**
     * Limpa o cache de permissões de todos os usuários de um grupo
     *
     * @param int $grupoId
     * @return void
     */
    public function limparCacheGrupo(int $grupoId): void
    {
        $grupo = GrupoUsuario::with('usuarios')->find($grupoId);

        if ($grupo) {
            foreach ($grupo->usuarios as $usuario) {
                $this->limparCachePermissoes($usuario->id);
            }
        }
    }

    /**
     * Verifica se o usuário tem pelo menos uma das permissões listadas
     *
     * @param int $usuarioId
     * @param array $permissoes Array de permissões ['criar_investimentos', 'editar_investimentos']
     * @return bool
     */
    public function temAlgumaPermissao(int $usuarioId, array $permissoes): bool
    {
        if ($this->ehAdmin($usuarioId)) {
            return true;
        }

        $permissoesUsuario = $this->obterPermissoesUsuario($usuarioId);

        foreach ($permissoes as $permissao) {
            if (in_array($permissao, $permissoesUsuario)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verifica se o usuário tem todas as permissões listadas
     *
     * @param int $usuarioId
     * @param array $permissoes
     * @return bool
     */
    public function temTodasPermissoes(int $usuarioId, array $permissoes): bool
    {
        if ($this->ehAdmin($usuarioId)) {
            return true;
        }

        $permissoesUsuario = $this->obterPermissoesUsuario($usuarioId);

        foreach ($permissoes as $permissao) {
            if (!in_array($permissao, $permissoesUsuario)) {
                return false;
            }
        }

        return true;
    }
}
