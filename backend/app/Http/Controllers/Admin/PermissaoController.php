<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoUsuario;
use App\Models\Permissao;
use App\Services\PermissaoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PermissaoController extends Controller
{
    protected $permissaoService;

    public function __construct(PermissaoService $permissaoService)
    {
        $this->permissaoService = $permissaoService;
    }

    /**
     * Lista todas as permissões do sistema
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $permissoes = Permissao::with('grupos:id,nome')
            ->orderBy('tabela')
            ->orderBy('acao')
            ->get();

        return response()->json([
            'sucesso' => true,
            'permissoes' => $permissoes,
        ]);
    }

    /**
     * Obtém permissões de um grupo específico
     *
     * @param int $grupoId
     * @return JsonResponse
     */
    public function obterPermissoes(int $grupoId): JsonResponse
    {
        $grupo = GrupoUsuario::with('permissoes:id,nome,tabela,acao')
            ->findOrFail($grupoId);

        // Busca todas as permissões disponíveis
        $todasPermissoes = Permissao::all();
        
        // IDs das permissões que o grupo possui
        $permissoesGrupo = $grupo->permissoes->pluck('id')->toArray();

        return response()->json([
            'sucesso' => true,
            'grupo' => [
                'id' => $grupo->id,
                'nome' => $grupo->nome,
            ],
            'permissoes_grupo' => $grupo->permissoes,
            'todas_permissoes' => $todasPermissoes,
            'permissoes_ids' => $permissoesGrupo,
        ]);
    }

    /**
     * Atualiza permissões de um grupo
     *
     * @param Request $request
     * @param int $grupoId
     * @return JsonResponse
     */
    public function atualizarPermissoes(Request $request, int $grupoId): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($grupoId);

        $request->validate([
            'permissoes' => 'required|array',
            'permissoes.*' => 'exists:permissoes,id',
        ], [
            'permissoes.required' => 'Selecione pelo menos uma permissão.',
            'permissoes.array' => 'As permissões devem ser um array.',
            'permissoes.*.exists' => 'Uma ou mais permissões são inválidas.',
        ]);

        // Atualiza as permissões do grupo
        $grupo->permissoes()->sync($request->permissoes);

        // Limpa cache de todos os usuários do grupo
        $this->permissaoService->limparCacheGrupo($grupoId);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Permissões atualizadas com sucesso',
            'total_permissoes' => count($request->permissoes),
        ]);
    }

    /**
     * Adiciona uma permissão específica a um grupo
     *
     * @param Request $request
     * @param int $grupoId
     * @return JsonResponse
     */
    public function adicionarPermissao(Request $request, int $grupoId): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($grupoId);

        $request->validate([
            'permissao_id' => 'required|exists:permissoes,id',
        ]);

        $permissaoId = $request->permissao_id;

        // Verifica se já possui a permissão
        if ($grupo->permissoes()->where('permissoes.id', $permissaoId)->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'O grupo já possui esta permissão',
            ], 400);
        }

        $grupo->permissoes()->attach($permissaoId);
        $this->permissaoService->limparCacheGrupo($grupoId);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Permissão adicionada com sucesso',
        ]);
    }

    /**
     * Remove uma permissão específica de um grupo
     *
     * @param int $grupoId
     * @param int $permissaoId
     * @return JsonResponse
     */
    public function removerPermissao(int $grupoId, int $permissaoId): JsonResponse
    {
        $grupo = GrupoUsuario::findOrFail($grupoId);
        
        // Verifica se é o grupo Admin
        if ($grupo->nome === 'Administrador') {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Não é possível remover permissões do grupo Administrador',
            ], 403);
        }

        Permissao::findOrFail($permissaoId); // Valida se a permissão existe

        if (!$grupo->permissoes()->where('permissoes.id', $permissaoId)->exists()) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'O grupo não possui esta permissão',
            ], 400);
        }

        $grupo->permissoes()->detach($permissaoId);
        $this->permissaoService->limparCacheGrupo($grupoId);

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Permissão removida com sucesso',
        ]);
    }

    /**
     * Cria uma nova permissão no sistema
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'tabela' => 'required|string|max:100',
            'acao' => 'required|in:criar,editar,excluir,visualizar',
        ], [
            'nome.required' => 'O nome da permissão é obrigatório.',
            'tabela.required' => 'A tabela é obrigatória.',
            'acao.required' => 'A ação é obrigatória.',
            'acao.in' => 'A ação deve ser: criar, editar, excluir ou visualizar.',
        ]);

        // Verifica duplicação
        $exists = Permissao::where('tabela', $request->tabela)
            ->where('acao', $request->acao)
            ->exists();

        if ($exists) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Já existe uma permissão com esta tabela e ação',
            ], 400);
        }

        $permissao = Permissao::create($request->only(['nome', 'tabela', 'acao']));

        return response()->json([
            'sucesso' => true,
            'mensagem' => 'Permissão criada com sucesso',
            'permissao' => $permissao,
        ], 201);
    }

    /**
     * Verifica permissões de um usuário específico
     *
     * @param int $usuarioId
     * @return JsonResponse
     */
    public function verificarPermissoesUsuario(int $usuarioId): JsonResponse
    {
        $permissoes = $this->permissaoService->obterPermissoesUsuario($usuarioId);

        return response()->json([
            'sucesso' => true,
            'usuario_id' => $usuarioId,
            'permissoes' => $permissoes,
            'total' => count($permissoes),
        ]);
    }
}
