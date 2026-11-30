@extends('layouts.app')

@section('titulo', 'Cadastrar Livro')

@section('conteudo')
    <h2>Cadastrar Novo Livro Físico</h2>

    <div class="card">
        <form method="POST" action="{{ route('livros.store') }}" class="formulario">
            @csrf

            <label>
                ISBN
                <input type="text" name="isbn" value="{{ old('isbn') }}" placeholder="Ex: 978-85">
            </label>
            @error('isbn')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Título
                <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="Ex: Estruturas de Dados">
            </label>
            @error('titulo')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Autor
                <input type="text" name="autor" value="{{ old('autor') }}" placeholder="Ex: Ana Souza">
            </label>
            @error('autor')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Ano de Publicação
                <input type="text" name="ano" value="{{ old('ano') }}" placeholder="Ex: 2024">
            </label>
            @error('ano')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Estante
                <input type="text" name="estante" value="{{ old('estante') }}" placeholder="Ex: Estante C-02">
            </label>
            @error('estante')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Número de Páginas
                <input type="text" name="paginas" value="{{ old('paginas') }}" placeholder="Ex: 280">
            </label>
            @error('paginas')
                <p class="erro">{{ $message }}</p>
            @enderror

            <button type="submit">Cadastrar Livro</button>
        </form>
    </div>

    <p>
        <a href="{{ route('livros.index') }}">&larr; Voltar para o acervo</a>
    </p>
@endsection