<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{
    public function produtos()
    {
        DB::statement("
            INSERT INTO produto_insercao (...)
            SELECT ...
            FROM vw_produtos_tratados_ativos
            ON CONFLICT (cod) DO UPDATE ...
        ");

        return response()->json(['status' => 'produtos sincronizados']);
    }

    public function precos()
    {
        DB::statement("
            INSERT INTO preco_insercao (...)
            SELECT ...
            FROM vw_precos_tratados_ativos
            ON CONFLICT (produto_cod) DO UPDATE ...
        ");

        return response()->json(['status' => 'precos sincronizados']);
    }
}
