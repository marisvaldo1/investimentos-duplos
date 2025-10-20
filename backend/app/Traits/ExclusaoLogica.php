<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth; // Para pegar o usuário logado

trait ExclusaoLogica
{
    /**
     * Inicializa a trait no modelo.
     */
    protected static function bootExclusaoLogica()
    {
        static::addGlobalScope('naoExcluido', function (Builder $builder) {
            $builder->where('excluido', false);
        });

        static::deleting(function (Model $model) {
            $model->excluido = true;
            $model->data_exclusao = now();
            $model->usuario_exclusao_id = Auth::id(); // Pega o ID do usuário logado
            $model->save();

            return false; // Impede a exclusão física do registro
        });
    }

    /**
     * Retorna apenas os registros excluídos logicamente.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function apenasExcluidos()
    {
        return static::withoutGlobalScope('naoExcluido')->where('excluido', true);
    }

    /**
     * Retorna todos os registros, incluindo os excluídos logicamente.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function comExcluidos()
    {
        return static::withoutGlobalScope('naoExcluido');
    }

    /**
     * Restaura um registro excluído logicamente.
     */
    public function restaurar()
    {
        $this->excluido = false;
        $this->data_exclusao = null;
        $this->usuario_exclusao_id = null;
        $this->save();
    }

    /**
     * Realiza a exclusão física (permanente) do registro.
     */
    public function forcarExclusao()
    {
        return parent::delete();
    }
}
