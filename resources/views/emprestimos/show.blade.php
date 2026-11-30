@extends('layouts.app')

@section('titulo', 'Detalhes do Empréstimo')

@section('conteudo')
    <h2>Detalhes do Empréstimo #{{ $indice }}</h2>

    <div class="card">
        <h3>Dados do Leitor e Prazos</h3>
        <p><strong>Membro:</strong> {{ $emprestimo->getMembro() }}</p>
        <p><strong>Matrícula:</strong> {{ $emprestimo->getMatricula() }}</p>
        <p><strong>Data do Empréstimo:</strong> {{ $emprestimo->getDataEmprestimo() }}</p>
        <p><strong>Devolução Prevista:</strong> {{ $emprestimo->getDataDevolucao() }}</p>

        <hr>

        <h3>Livro Emprestado (Composição)</h3>
        <p><strong>Título:</strong> {{ $emprestimo->getLivro()->getTitulo() }}</p>
        <p><strong>ISBN:</strong> {{ $emprestimo->getLivro()->getIsbn() }}</p>
        <p><strong>Autor:</strong> {{ $emprestimo->getLivro()->getAutor() }}</p>
        <p><strong>Ano:</strong> {{ $emprestimo->getLivro()->getAno() }}</p>
    </div>

    <p>
        <a href="{{ route('emprestimos.index') }}">&larr; Voltar para empréstimos</a>
    </p>
@endsection