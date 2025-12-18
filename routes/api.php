<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SincronizacaoController;
use App\Http\Controllers\ProdutosController;

Route::post('/sincronizar/produtos', [SincronizacaoController::class, 'produtos']);
Route::post('/sincronizar/precos', [SincronizacaoController::class, 'precos']);
Route::get('/produtos/lista', [ProdutosController::class, 'lista']);
