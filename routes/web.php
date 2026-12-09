<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\BarracaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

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

Route::any('/eco', function (Request $request) {
    return [
        'verbo' => $request->method(),
        'dados' => $request->all(),
    ];
});

Route::controller(ProdutoController::class)
    ->prefix('produtos')
    ->name('produtos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/categoria/{categoria}', 'categoria')
            ->whereAlpha('categoria')
            ->name('categoria');
        Route::get('/{id}/json', 'showJson')
            ->whereNumber('id')
            ->name('show-json');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::permanentRedirect('/produtos/novo', '/produtos/create');
Route::permanentRedirect('/produtos/criar', '/produtos/create');

Route::resource('produtos', ProdutoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['produtos' => 'indice']);

Route::get('/inscricao', [InscricaoController::class, 'create'])
    ->name('inscricao.create');

Route::post('/inscricao', [InscricaoController::class, 'store'])
    ->name('inscricao.store');

Route::get('/status', fn () => ['status' => 'ok']);

Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::resource('barracas', BarracaController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy'])
    ->whereNumber('barraca');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});