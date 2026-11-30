<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/status', function () {
    return 'Acervo da Biblioteca do Campus ativo e disponível para consultas.';
});

Route::get('/livros', function () {
    $livros = [
        ['isbn' => '978-1', 'titulo' => 'Aprenda PHP', 'autor' => 'João Dev', 'ano' => 2023],
        ['isbn' => '978-2', 'titulo' => 'Banco de Dados', 'autor' => 'Maria Silva', 'ano' => 2021],
        ['isbn' => '978-3', 'titulo' => 'Raspberry Pi', 'autor' => 'Carlos Silva', 'ano' => 2019],
        ['isbn' => '978-6', 'titulo' => 'Python para Iniciantes', 'autor' => 'Wilson Oliveira', 'ano' => 2022],
        ['isbn' => '978-7', 'titulo' => 'Banco de Dados 2', 'autor' => 'Maria Silva', 'ano' => 2025],
    ];

    return view('livros.index', ['livros' => $livros]);
})->name('livros.index');

Route::get('/cadastro', function () {
    return view('cadastro');
})->name('cadastro');

Route::get('/alugar', function () {
    return view('alugar');
})->name('alugar');

Route::get('/livros/{id}', function (int $id) {
    return "Detalhes do livro número {$id} do acervo";
})->whereNumber('id');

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