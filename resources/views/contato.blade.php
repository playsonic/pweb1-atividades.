@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato da Feira Digital</h1>

    @if (session('sucesso'))
        <p><strong>{{ session('sucesso') }}</strong></p>
    @endif

    <form method="POST" action="{{ route('contato') }}">
        @csrf

        <p>
            <label for="mensagem">Mensagem:</label><br>
            <textarea id="mensagem" name="mensagem" rows="4" cols="40">{{ old('mensagem') }}</textarea>
        </p>
        @error('mensagem') <small>{{ $message }}</small> @enderror

        <p>
            <button type="submit">Enviar</button>
        </p>
    </form>
@endsection