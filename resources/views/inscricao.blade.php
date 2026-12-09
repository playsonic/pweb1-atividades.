@extends('layouts.app')

@section('titulo', 'Inscrição de Produtores')

@section('conteudo')
    <h1>Inscrição de Produtores</h1>

    @if (session('sucesso'))
        <p><strong>{{ session('sucesso') }}</strong></p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('inscricao.store') }}" method="POST">
        @csrf

        <p>
            <label for="nome">Nome:</label><br>
            <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required minlength="3" maxlength="100">
            @error('nome') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="email">E-mail:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150">
            @error('email') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="produto">Produto:</label><br>
            <input type="text" id="produto" name="produto" value="{{ old('produto') }}" required minlength="2" maxlength="100">
            @error('produto') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="quantidade">Quantidade:</label><br>
            <input type="number" id="quantidade" name="quantidade" value="{{ old('quantidade') }}" required min="1" max="10000">
            @error('quantidade') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label for="telefone">Telefone (11 dígitos):</label><br>
            <input
                type="tel"
                id="telefone"
                name="telefone"
                value="{{ old('telefone') }}"
                inputmode="numeric"
                pattern="[0-9]{11}"
                maxlength="11"
                oninput="this.value = this.value.replace(/\D/g, '')"
                placeholder="88999999999"
            >
            @error('telefone') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <button type="submit">Enviar inscrição</button>
        </p>
    </form>
@endsection