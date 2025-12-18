<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class SincronizacaoController extends Controller
{
    public function produtos(): JsonResponse
    {
        DB::statement("
            INSERT INTO produto_insercao (
              cod, nome, categoria, subcategoria, descricao,
              fabricante, modelo, cor,
              peso_kg, largura_cm, altura_cm, profundidade_cm,
              unidade, data_cadastro, ativo, updated_at
            )
            SELECT
              cod, nome, categoria, subcategoria, descricao,
              fabricante, modelo, cor,
              peso_kg, largura_cm, altura_cm, profundidade_cm,
              unidade, data_cadastro, ativo, now()
            FROM vw_produtos_tratados_ativos
            ON CONFLICT (cod) DO UPDATE SET
              nome = EXCLUDED.nome,
              categoria = EXCLUDED.categoria,
              subcategoria = EXCLUDED.subcategoria,
              descricao = EXCLUDED.descricao,
              fabricante = EXCLUDED.fabricante,
              modelo = EXCLUDED.modelo,
              cor = EXCLUDED.cor,
              peso_kg = EXCLUDED.peso_kg,
              largura_cm = EXCLUDED.largura_cm,
              altura_cm = EXCLUDED.altura_cm,
              profundidade_cm = EXCLUDED.profundidade_cm,
              unidade = EXCLUDED.unidade,
              data_cadastro = EXCLUDED.data_cadastro,
              ativo = EXCLUDED.ativo,
              updated_at = now();
        ");

        return response()->json([
            'status' => 'ok',
            'mensagem' => 'Produtos sincronizados com sucesso'
        ]);
    }

    public function precos(): JsonResponse
    {
        DB::statement("
            INSERT INTO preco_insercao (
              produto_cod, valor_base, moeda,
              desconto_txt, acrescimo_txt, valor_promocional_txt,
              dt_ini_promo_txt, dt_fim_promo_txt, dt_atual_txt,
              origem, tipo_cliente, vendedor_responsavel,
              obs, status, updated_at
            )
            SELECT
              cod, valor_base, moeda,
              desconto_txt, acrescimo_txt, valor_promocional_txt,
              dt_ini_promo_txt, dt_fim_promo_txt, dt_atual_txt,
              origem, tipo_cliente, vendedor_responsavel,
              obs, status, now()
            FROM vw_precos_tratados_ativos
            WHERE EXISTS (
              SELECT 1 FROM produto_insercao p WHERE p.cod = vw_precos_tratados_ativos.cod
            )
            ON CONFLICT (produto_cod) DO UPDATE SET
              valor_base = EXCLUDED.valor_base,
              moeda = EXCLUDED.moeda,
              desconto_txt = EXCLUDED.desconto_txt,
              acrescimo_txt = EXCLUDED.acrescimo_txt,
              valor_promocional_txt = EXCLUDED.valor_promocional_txt,
              dt_ini_promo_txt = EXCLUDED.dt_ini_promo_txt,
              dt_fim_promo_txt = EXCLUDED.dt_fim_promo_txt,
              dt_atual_txt = EXCLUDED.dt_atual_txt,
              origem = EXCLUDED.origem,
              tipo_cliente = EXCLUDED.tipo_cliente,
              vendedor_responsavel = EXCLUDED.vendedor_responsavel,
              obs = EXCLUDED.obs,
              status = EXCLUDED.status,
              updated_at = now();
        ");

        return response()->json([
            'status' => 'ok',
            'mensagem' => 'Preços sincronizados com sucesso'
        ]);
    }
}
