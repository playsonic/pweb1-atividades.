<?php

use App\Http\Controllers\LivroController;
use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/status', function () {
    return 'Acervo da Biblioteca do Campus ativo e disponível para consultas.';
});

Route::get('/livros', [LivroController::class, 'index'])->name('livros.index');
Route::get('/livros/{id}', [LivroController::class, 'show'])
    ->whereNumber('id')
    ->name('livros.show');

Route::get('/cadastro', function () {
    return view('cadastro');
})->name('cadastro');

Route::get('/alugar', function () {
    return view('alugar');
})->name('alugar');

Route::get('/membros/{matricula}', function (string $matricula) {
    return "Perfil do membro da biblioteca — Matrícula: {$matricula}";
})->whereNumber('matricula');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo à Biblioteca do Campus.";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::fallback(function () {
    return response('Essa página não existe no sistema da Biblioteca do Campus.', 404);
});