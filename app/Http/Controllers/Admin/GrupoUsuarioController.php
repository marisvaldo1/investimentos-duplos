<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoUsuario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class GrupoUsuarioController extends Controller
{
    /**
     * Lista todos os grupos de usuários
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $grupos = GrupoUsuario::withCount('usuarios')
            ->with('permissoes:id,nome,tabela,acao')
            ->get();

        return response()->json([
            'sucesso' => true,
            'grupos' => $grupos,
        ]);
    }

    /**
     * Cria um novo grupo de usuários
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nome' => 'required|string|max:100|unique:grupos_usuarios,nome',
            'descricao' => 'nullable|string|max:255',
        ], [
            'nome.required' => 'O nome do grupo é obrigatório.',
            'nome.unique' => 'Já existe um grupo com este nome.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
        ]);

        $grupo = GrupoUsuario::create($request->only(['nome', 'descricao']));

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Grupo criado com sucesso',
            'grupo' => $grupo,
        ], 201);
    }

    /**
     * Exibe detalhes de um grupo específico
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $grupo = GrupoUsuario::with(['usuarios:id,name,email', 'permissoes:id,nome,tabela,acao'])
            ->findOrFail($id);

        return response()->json([
            'sucesso' => true,
            'grupo' => $grupo,
        ]);
    }

    /**
     * Atualiza um grupo de usuários
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($id);

        $request->validate([
            'nome' => 'required|string|max:100|unique:grupos_usuarios,nome,' . $id,
            'descricao' => 'nullable|string|max:255',
        ], [
            'nome.required' => 'O nome do grupo é obrigatório.',
            'nome.unique' => 'Já existe um grupo com este nome.',
        ]);

        $grupo->update($request->only(['nome', 'descricao']));

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Grupo atualizado com sucesso',
            'grupo' => $grupo,
        ]);
    }

    /**
     * Remove um grupo de usuários
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($id);

        // Verifica se é o grupo Administrador (não pode ser excluído)
        if ($grupo->nome === 'Administrador') {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'O grupo Administrador não pode ser excluído',
            ], 403);
        }

        // Verifica se há usuários no grupo
        if ($grupo->usuarios()->count() > 0) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Não é possível excluir um grupo com usuários. Remova os usuários primeiro.',
            ], 400);
        }

        $grupo->delete();

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Grupo excluído com sucesso',
        ]);
    }

    /**
     * Adiciona um usuário ao grupo
     *
     * @param Request $request
     * @param int $grupoId
     * @return JsonResponse
     */
    public function adicionarUsuario(Request $request, int $grupoId): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($grupoId);

        $request->validate([
            'usuario_id' => 'required|exists:users,id',
        ], [
            'usuario_id.required' => 'O ID do usuário é obrigatório.',
            'usuario_id.exists' => 'Usuário não encontrado.',
        ]);

        $usuarioId = $request->usuario_id;

        // Verifica se já está no grupo
        if ($grupo->usuarios()->where('users.id', $usuarioId)->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário já está neste grupo',
            ], 400);
        }

        // Remove de outros grupos e adiciona no novo
        $usuario = User::findOrFail($usuarioId);
        $usuario->grupos()->sync([$grupoId]);

        // Limpa cache de permissões
        $permissaoService = app(\App\Services\PermissaoService::class);
        $permissaoService->limparCachePermissoes($usuarioId);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário adicionado ao grupo com sucesso',
        ]);
    }

    /**
     * Remove um usuário do grupo
     *
     * @param int $grupoId
     * @param int $usuarioId
     * @return JsonResponse
     */
    public function removerUsuario(int $grupoId, int $usuarioId): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($grupoId);
        $usuario = User::findOrFail($usuarioId);

        if (!$grupo->usuarios()->where('users.id', $usuarioId)->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não está neste grupo',
            ], 400);
        }

        $grupo->usuarios()->detach($usuarioId);

        // Limpa cache de permissões
        $permissaoService = app(\App\Services\PermissaoService::class);
        $permissaoService->limparCachePermissoes($usuarioId);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Usuário removido do grupo com sucesso',
        ]);
    }

    /**
     * Lista todos os usuários de um grupo
     *
     * @param int $grupoId
     * @return JsonResponse
     */
    public function listarUsuarios(int $grupoId): JsonResponse
    {
        $grupo = GrupoUsuario::with('usuarios:id,name,email,created_at')
            ->findOrFail($grupoId);

        return response()->json([
            'sucesso' => true,
            'grupo' => $grupo->nome,
            'usuarios' => $grupo->usuarios,
        ]);
    }
}
