@extends('layouts.app')

@section('titulo', $livro->getTitulo())

@section('conteudo')
    <h2>Detalhes do Livro #{{ $livro->getId() }}</h2>

    <div class="card">
        <p><strong>Título:</strong> {{ $livro->getTitulo() }}</p>
        <p><strong>Autor:</strong> {{ $livro->getAutor() }}</p>
        <p><strong>ISBN:</strong> {{ $livro->getIsbn() }}</p>
        <p><strong>Ano de Publicação:</strong> {{ $livro->getAno() }}</p>
        <p><strong>Modalidade / Formato:</strong> {{ $livro->getFormato() }}</p>
    </div>

    <p>
        <a href="{{ route('livros.index') }}">&larr; Voltar para o acervo</a>
    </p>
@endsection