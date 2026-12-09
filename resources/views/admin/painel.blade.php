@extends('layouts.app')

@section('titulo', 'Painel Administrativo')

@section('conteudo')
    <h1>Painel Administrativo</h1>

    @if (session('sucesso'))
        <p><strong>{{ session('sucesso') }}</strong></p>
    @endif

    <p><strong>Total de produtos cadastrados na sessão:</strong> {{ count($cadastrados) }}</p>

    <h2>Quantidade por tipo</h2>
    <ul>
        @forelse ($porTipo as $tipo => $quantidade)
            <li>{{ $tipo }}: {{ $quantidade }}</li>
        @empty
            <li>Nenhum produto cadastrado na sessão.</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit">Limpar cadastros</button>
    </form>

    <p>
        <a href="{{ route('admin.ajuda') }}">Ajuda da área administrativa</a>
    </p>
@endsection