<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Investimento;
use App\Services\CalculoInvestimentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InvestimentoController extends Controller
{
    protected $calculoService;

    public function __construct(CalculoInvestimentoService $calculoService)
    {
        $this->calculoService = $calculoService;
    }

    /**
     * Lista todos os investimentos do usuário autenticado.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $investimentos = Auth::user()->investimentos()->get();
        return response()->json($investimentos);
    }

    /**
     * Armazena um novo investimento.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'ativo' => 'required|string|max:255',
            'tipo' => 'required|in:CALL,PUT',
            'cotacao_atual' => 'required|numeric|min:0',
            'abertura' => 'required|numeric|min:0',
            'tae' => 'required|numeric',
            'strike' => 'required|numeric|min:0',
            'distancia' => 'required|numeric',
            'prazo' => 'required|integer|min:0',
            'cripto' => 'required|numeric',
            'premio_cripto' => 'required|numeric',
            'premio_usd' => 'required|numeric',
            'resultado_percentual' => 'required|numeric',
            'data_exercicio' => 'required|date',
            'dias_exercicio' => 'required|integer|min:0',
            'exercido' => 'boolean',
        ], [
            // Mensagens de validação em português
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'max' => 'O campo :attribute não pode ter mais que :max caracteres.',
            'in' => 'O campo :attribute deve ser CALL ou PUT.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'min' => 'O campo :attribute deve ser no mínimo :min.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.'
        ]);

        $investimento = Auth::user()->investimentos()->create($request->all());

        return response()->json($investimento, 201);
    }

    /**
     * Exibe os detalhes de um investimento específico.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Investimento $investimento
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function show(Request $request, Investimento $investimento)
    {
        // Garante que o usuário só possa ver seus próprios investimentos (mesmo com rotas protegidas)
        if ($request->user()->id !== $investimento->usuario_id) {
            throw ValidationException::withMessages([
                'mensagem' => ['Você não tem permissão para visualizar este investimento.'],
            ])->status(403); // 403 Forbidden
        }

        return response()->json($investimento);
    }

    /**
     * Atualiza um investimento existente.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Investimento $investimento
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, Investimento $investimento)
    {
        // Garante que o usuário só possa atualizar seus próprios investimentos
        if ($request->user()->id !== $investimento->usuario_id) {
            throw ValidationException::withMessages([
                'mensagem' => ['Você não tem permissão para atualizar este investimento.'],
            ])->status(403);
        }

        $request->validate([
            'ativo' => 'sometimes|required|string|max:255',
            'tipo' => 'sometimes|required|in:CALL,PUT',
            'cotacao_atual' => 'sometimes|required|numeric|min:0',
            'abertura' => 'sometimes|required|numeric|min:0',
            'tae' => 'sometimes|required|numeric',
            'strike' => 'sometimes|required|numeric|min:0',
            'distancia' => 'sometimes|required|numeric',
            'prazo' => 'sometimes|required|integer|min:0',
            'cripto' => 'sometimes|required|numeric',
            'premio_cripto' => 'sometimes|required|numeric',
            'premio_usd' => 'sometimes|required|numeric',
            'resultado_percentual' => 'sometimes|required|numeric',
            'data_exercicio' => 'sometimes|required|date',
            'dias_exercicio' => 'sometimes|required|integer|min:0',
            'exercido' => 'sometimes|boolean',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'max' => 'O campo :attribute não pode ter mais que :max caracteres.',
            'in' => 'O campo :attribute deve ser CALL ou PUT.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'min' => 'O campo :attribute deve ser no mínimo :min.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.'
        ]);

        $investimento->update($request->all());

        return response()->json($investimento);
    }

    /**
     * "Deleta" (exclusão lógica) um investimento.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Investimento $investimento
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Request $request, Investimento $investimento)
    {
        // Garante que o usuário só possa deletar seus próprios investimentos
        if ($request->user()->id !== $investimento->usuario_id) {
            throw ValidationException::withMessages([
                'mensagem' => ['Você não tem permissão para deletar este investimento.'],
            ])->status(403);
        }

        $investimento->delete(); // Usa o método delete da nossa trait ExclusaoLogica
        // O método delete da trait retorna false para o evento de exclusão física,
        // mas o status 204 indica sucesso na requisição de exclusão lógica.

        return response()->json(null, 204); // 204 No Content
    }

    /**
     * Retorna um resumo mensal dos investimentos do usuário.
     * (Exemplo de endpoint adicional)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resumoMensal(Request $request)
    {
        $resumo = Auth::user()->investimentos()
                    ->selectRaw('strftime("%Y-%m", criado_em) as mes_ano, count(*) as total_investimentos, sum(premio_usd) as total_premio_usd')
                    ->groupBy('mes_ano')
                    ->orderBy('mes_ano', 'asc')
                    ->get();

        return response()->json($resumo);
    }

    /**
     * Retorna estatísticas gerais dos investimentos do usuário
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function estatisticas(Request $request)
    {
        $investimentos = Auth::user()->investimentos;
        $estatisticas = $this->calculoService->calcularEstatisticasGerais($investimentos);

        return response()->json([
            'sucesso' => true,
            'estatisticas' => $estatisticas,
        ]);
    }

    /**
     * Retorna resumo completo de um investimento específico
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Investimento $investimento
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function resumo(Request $request, Investimento $investimento)
    {
        // Garante que o usuário só possa ver seus próprios investimentos
        if ($request->user()->id !== $investimento->usuario_id) {
            throw ValidationException::withMessages([
                'mensagem' => ['Você não tem permissão para visualizar este investimento.'],
            ])->status(403);
        }

        $resumo = $this->calculoService->calcularResumoCompleto($investimento);

        return response()->json([
            'sucesso' => true,
            'resumo' => $resumo,
        ]);
    }
}
