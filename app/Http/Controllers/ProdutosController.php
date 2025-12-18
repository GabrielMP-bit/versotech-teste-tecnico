<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ProdutosController extends Controller
{
    public function lista()
    {
        $dados = DB::table('produto_insercao as p')
            ->leftJoin('preco_insercao as pr', 'pr.produto_cod', '=', 'p.cod')
            ->select(
                'p.cod',
                'p.nome',
                'p.categoria',
                'pr.valor_base as preco',
                'pr.moeda',
                'pr.status as status_preco'
            )
            ->orderBy('p.cod')
            ->get();

        return response()->json($dados);
    }
}
