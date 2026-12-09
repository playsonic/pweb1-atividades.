<?php

use App\Http\Controllers\CardapioController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\ProdutoController;
use App\Domain\Feira\ProdutoPorPeso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Feira Digital',
        'tema' => 'Tema 01: venda de produtos da feira',
    ]);
})->name('inicio');

Route::get('/feira', function () {
    $produtos = ['Queijo coalho', 'Mel de abelha', 'Rapadura'];

    return view('feira', [
        'titulo' => 'Feira Digital',
        'produtos' => $produtos,
    ]);
})->name('feira');

Route::redirect('/loja', '/feira');
Route::redirect('/inicio', '/ola/visitante');
Route::permanentRedirect('/produtos-antigos', '/produtos');
Route::permanentRedirect('/catalogo', '/produtos');

Route::get('/cardapio', [CardapioController::class, 'index'])
    ->name('cardapio');

Route::view('/sobre', 'sobre', ['versao' => '2.0'])
    ->name('sobre');

Route::view('/manutencao', 'manutencao', [], 503);

Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate(['mensagem' => 'required|min:10']);

        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', function (Request $request) {
    return [
        'verbo' => $request->method(),
        'dados' => $request->all(),
    ];
});

Route::get('/produtos', [ProdutoController::class, 'index'])
    ->name('produtos.index');

Route::get('/produtos/criar', [ProdutoController::class, 'create'])
    ->name('produtos.create');

Route::post('/produtos', [ProdutoController::class, 'store'])
    ->name('produtos.store');

Route::get('/produtos/json', [ProdutoController::class, 'json'])
    ->name('produtos.json');

Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'categoria'])
    ->whereAlpha('categoria')
    ->name('produtos.categoria');

Route::get('/produtos/{id}/json', [ProdutoController::class, 'showJson'])
    ->whereNumber('id')
    ->name('produtos.show-json');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

Route::get('/inscricao', [InscricaoController::class, 'create'])
    ->name('inscricao.create');

Route::post('/inscricao', [InscricaoController::class, 'store'])
    ->name('inscricao.store');

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $feijao = new ProdutoPorPeso('Feijão', 12.0, 'grão', 12);
    $total = number_format($feijao->calcularPreco($quantidade), 2, ',', '.');

    return "$quantidade kg de {$feijao->getNome()} custam R$ $total";
})->where('quantidade', '[0-9]+(\.[0-9]+)?');

Route::get('/status', fn () => ['status' => 'ok']);

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});