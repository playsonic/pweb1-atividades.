<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Rota inicial (equivalente a ?pagina=home — listagem de Alunos e Professores)
Route::get('/', function () {
    return view('home');
});

// Rotas que devolvem texto (conforme solicitado na Atividade 01)
Route::get('/sobre', function () {
    return 'Sistema de Gestão da Biblioteca do Campus';
});

Route::get('/status', function () {
    return 'Acervo da Biblioteca do Campus ativo e disponível para consultas.';
});

// Rotas que devolvem views baseadas nas páginas do sistema original
Route::get('/livros', function () {
    return view('livros');
});

Route::get('/cadastro', function () {
    return view('cadastro');
});

Route::get('/alugar', function () {
    return view('alugar');
});

Route::get('/contato', function () {
    return view('contato');
});