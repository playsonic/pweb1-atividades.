@extends('layouts.app')

@section('titulo', 'Novo Empréstimo')

@section('conteudo')
    <h2>Registrar Novo Empréstimo</h2>

    <div class="card">
        <form method="POST" action="{{ route('emprestimos.store') }}" class="formulario">
            @csrf

            <label>
                Livro do Acervo
                <select name="livro_id">
                    <option value="">-- Selecione um livro --</option>
                    @foreach ($livros as $livro)
                        <option value="{{ $livro->getId() }}" @selected(old('livro_id') == $livro->getId())>
                            {{ $livro->getTitulo() }} — {{ $livro->getAutor() }} (ISBN: {{ $livro->getIsbn() }})
                        </option>
                    @endforeach
                </select>
            </label>
            @error('livro_id')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Nome do Membro
                <input type="text" name="membro" value="{{ old('membro') }}" placeholder="Ex: Carlos Eduardo">
            </label>
            @error('membro')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Matrícula
                <input type="text" name="matricula" value="{{ old('matricula') }}" placeholder="Ex: 2025104012">
            </label>
            @error('matricula')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Data do Empréstimo
                <input type="date" name="data_emprestimo" value="{{ old('data_emprestimo', date('Y-m-d')) }}">
            </label>
            @error('data_emprestimo')
                <p class="erro">{{ $message }}</p>
            @enderror

            <label>
                Data de Devolução
                <input type="date" name="data_devolucao" value="{{ old('data_devolucao') }}">
            </label>
            @error('data_devolucao')
                <p class="erro">{{ $message }}</p>
            @enderror

            <button type="submit">Registrar Empréstimo</button>
        </form>
    </div>

    <p>
        <a href="{{ route('emprestimos.index') }}">&larr; Voltar para empréstimos</a>
    </p>
@endsection