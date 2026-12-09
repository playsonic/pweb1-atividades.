@extends('layouts.app')

@section('titulo', 'Cadastrar Produto')

@section('conteudo')
    <h1>Cadastrar produto na feira</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf

        <p>
            <label for="tipo">Tipo:</label>
            <select id="tipo" name="tipo" required>
                <option value="peso" @selected(old('tipo') === 'peso')>Por kg</option>
                <option value="unidade" @selected(old('tipo') === 'unidade')>Por unidade</option>
            </select>
            @error('tipo') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required minlength="3" maxlength="100">
            @error('nome') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="preco">Preço (R$):</label>
            <input type="number" id="preco" name="preco" value="{{ old('preco') }}" required step="0.01" min="0.01" max="999999.99" placeholder="0.00">
            @error('preco') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="categoria">Categoria:</label>
            <input type="text" id="categoria" name="categoria" value="{{ old('categoria') }}" minlength="2" maxlength="50" placeholder="Ex.: laticinios, doces">
            @error('categoria') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="estoque">Estoque:</label>
            <input type="number" id="estoque" name="estoque" value="{{ old('estoque', 0) }}" min="0" max="100000">
            @error('estoque') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Cadastrar</button>
            <a href="{{ route('produtos.index') }}">Cancelar</a>
        </p>
    </form>
@endsection