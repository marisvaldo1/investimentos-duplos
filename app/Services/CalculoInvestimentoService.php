<?php

namespace App\Services;

use App\Models\Investimento;
use Carbon\Carbon;

class CalculoInvestimentoService
{
    /**
     * Calcula a TAE (Taxa Anual Equivalente) de um investimento
     *
     * @param float $valorInicial
     * @param float $valorAtual
     * @param Carbon $dataInicio
     * @param Carbon|null $dataFim (null = hoje)
     * @return float
     */
    public function calcularTAE(float $valorInicial, float $valorAtual, Carbon $dataInicio, ?Carbon $dataFim = null): float
    {
        $dataFim = $dataFim ?? Carbon::now();
        
        // Calcula o número de dias
        $dias = $dataInicio->diffInDays($dataFim);
        
        if ($dias == 0 || $valorInicial <= 0) {
            return 0.0;
        }

        // Calcula o retorno total
        $retorno = ($valorAtual - $valorInicial) / $valorInicial;
        
        // Converte para anual: TAE = (1 + retorno) ^ (365/dias) - 1
        $tae = (pow(1 + $retorno, 365 / $dias) - 1) * 100;
        
        return round($tae, 2);
    }

    /**
     * Calcula TAE de um investimento específico
     *
     * @param Investimento $investimento
     * @return float
     */
    public function calcularTAEInvestimento(Investimento $investimento): float
    {
        return $this->calcularTAE(
            (float) $investimento->valor_inicial,
            (float) $investimento->valor_atual,
            $investimento->data_inicio,
            $investimento->data_fim
        );
    }

    /**
     * Calcula o resultado (lucro/prejuízo) de um investimento
     *
     * @param float $valorInicial
     * @param float $valorAtual
     * @return array ['valor' => float, 'percentual' => float, 'tipo' => 'lucro'|'prejuizo'|'neutro']
     */
    public function calcularResultado(float $valorInicial, float $valorAtual): array
    {
        $diferenca = $valorAtual - $valorInicial;
        $percentual = $valorInicial > 0 ? ($diferenca / $valorInicial) * 100 : 0;

        $tipo = 'neutro';
        if ($diferenca > 0) {
            $tipo = 'lucro';
        } elseif ($diferenca < 0) {
            $tipo = 'prejuizo';
        }

        return [
            'valor' => round($diferenca, 2),
            'percentual' => round($percentual, 2),
            'tipo' => $tipo,
            'valor_formatado' => ($diferenca >= 0 ? '+' : '') . 'R$ ' . number_format(abs($diferenca), 2, ',', '.'),
            'percentual_formatado' => ($diferenca >= 0 ? '+' : '') . number_format($percentual, 2, ',', '.') . '%',
        ];
    }

    /**
     * Calcula resultado de um investimento específico
     *
     * @param Investimento $investimento
     * @return array
     */
    public function calcularResultadoInvestimento(Investimento $investimento): array
    {
        return $this->calcularResultado(
            (float) $investimento->valor_inicial,
            (float) $investimento->valor_atual
        );
    }

    /**
     * Calcula distância até a meta em dias e percentual
     *
     * @param float $valorAtual
     * @param float $valorMeta
     * @param float $taxaDiariaMedia Taxa de crescimento diário média em %
     * @return array
     */
    public function calcularDistanciaMeta(float $valorAtual, float $valorMeta, float $taxaDiariaMedia = 0): array
    {
        if ($valorAtual >= $valorMeta) {
            return [
                'atingida' => true,
                'faltam_reais' => 0,
                'faltam_percentual' => 0,
                'dias_estimados' => 0,
                'data_estimada' => Carbon::now(),
                'mensagem' => 'Meta atingida!',
            ];
        }

        $faltamReais = $valorMeta - $valorAtual;
        $faltamPercentual = ($faltamReais / $valorMeta) * 100;

        // Estima dias baseado na taxa diária
        $diasEstimados = 0;
        $dataEstimada = null;

        if ($taxaDiariaMedia > 0) {
            // Fórmula: dias = log(valorMeta/valorAtual) / log(1 + taxa/100)
            $diasEstimados = (int) ceil(log($valorMeta / $valorAtual) / log(1 + $taxaDiariaMedia / 100));
            $dataEstimada = Carbon::now()->addDays($diasEstimados);
        }

        return [
            'atingida' => false,
            'faltam_reais' => round($faltamReais, 2),
            'faltam_percentual' => round($faltamPercentual, 2),
            'dias_estimados' => $diasEstimados,
            'data_estimada' => $dataEstimada,
            'faltam_formatado' => 'R$ ' . number_format($faltamReais, 2, ',', '.'),
            'mensagem' => $diasEstimados > 0 
                ? "Faltam aproximadamente {$diasEstimados} dias para atingir a meta"
                : "Configure uma taxa de crescimento para estimar o prazo",
        ];
    }

    /**
     * Calcula distância até meta de um investimento
     *
     * @param Investimento $investimento
     * @return array
     */
    public function calcularDistanciaMetaInvestimento(Investimento $investimento): array
    {
        // Calcula taxa diária média baseada no histórico
        $dias = $investimento->data_inicio->diffInDays(Carbon::now());
        $taxaDiariaMedia = 0;

        if ($dias > 0) {
            $retornoTotal = (($investimento->valor_atual - $investimento->valor_inicial) / $investimento->valor_inicial) * 100;
            $taxaDiariaMedia = $retornoTotal / $dias;
        }

        return $this->calcularDistanciaMeta(
            (float) $investimento->valor_atual,
            (float) $investimento->valor_meta,
            $taxaDiariaMedia
        );
    }

    /**
     * Calcula resumo completo de um investimento
     *
     * @param Investimento $investimento
     * @return array
     */
    public function calcularResumoCompleto(Investimento $investimento): array
    {
        $resultado = $this->calcularResultadoInvestimento($investimento);
        $tae = $this->calcularTAEInvestimento($investimento);
        $distanciaMeta = $this->calcularDistanciaMetaInvestimento($investimento);

        return [
            'investimento_id' => $investimento->id,
            'valor_inicial' => (float) $investimento->valor_inicial,
            'valor_atual' => (float) $investimento->valor_atual,
            'valor_meta' => (float) $investimento->valor_meta,
            'tae' => $tae,
            'resultado' => $resultado,
            'distancia_meta' => $distanciaMeta,
            'dias_investimento' => $investimento->data_inicio->diffInDays(Carbon::now()),
            'data_inicio' => $investimento->data_inicio->format('d/m/Y'),
            'status' => $investimento->status,
        ];
    }

    /**
     * Calcula estatísticas consolidadas de múltiplos investimentos
     *
     * @param \Illuminate\Database\Eloquent\Collection $investimentos
     * @return array
     */
    public function calcularEstatisticasGerais($investimentos): array
    {
        if ($investimentos->isEmpty()) {
            return [
                'total_investido' => 0,
                'valor_atual_total' => 0,
                'resultado_total' => 0,
                'resultado_percentual' => 0,
                'tae_media' => 0,
                'total_investimentos' => 0,
            ];
        }

        $totalInvestido = $investimentos->sum('valor_inicial');
        $valorAtualTotal = $investimentos->sum('valor_atual');
        $resultadoTotal = $valorAtualTotal - $totalInvestido;
        $resultadoPercentual = $totalInvestido > 0 ? ($resultadoTotal / $totalInvestido) * 100 : 0;

        // Calcula TAE média ponderada pelo valor
        $somaTAEPonderada = 0;
        foreach ($investimentos as $inv) {
            $tae = $this->calcularTAEInvestimento($inv);
            $peso = $inv->valor_inicial / $totalInvestido;
            $somaTAEPonderada += $tae * $peso;
        }

        return [
            'total_investido' => round($totalInvestido, 2),
            'valor_atual_total' => round($valorAtualTotal, 2),
            'resultado_total' => round($resultadoTotal, 2),
            'resultado_percentual' => round($resultadoPercentual, 2),
            'tae_media' => round($somaTAEPonderada, 2),
            'total_investimentos' => $investimentos->count(),
            'investimentos_lucro' => $investimentos->filter(function($inv) {
                return $inv->valor_atual > $inv->valor_inicial;
            })->count(),
            'investimentos_prejuizo' => $investimentos->filter(function($inv) {
                return $inv->valor_atual < $inv->valor_inicial;
            })->count(),
        ];
    }
}
