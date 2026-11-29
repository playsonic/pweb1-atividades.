<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/quem-somos', function () {
    return 'Sistema de Gestão da Biblioteca do Campus';
})->name('sobre');

Route::get('/status', function () {
    return 'Acervo da Biblioteca do Campus ativo e disponível para consultas.';
});

Route::get('/livros', function () {
    return view('livros');
})->name('livros');

Route::get('/cadastro', function () {
    return view('cadastro');
})->name('cadastro');

Route::get('/alugar', function () {
    return view('alugar');
})->name('alugar');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');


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
