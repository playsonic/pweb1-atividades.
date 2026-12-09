@extends('layouts.app')

@section('titulo', 'Painel Administrativo')

@section('conteudo')
    @php
        $listaCadastrados = is_array($cadastrados ?? null) ? $cadastrados : [];
        $listaPorTipo = is_array($porTipo ?? null) ? $porTipo : [];
    @endphp

    <h1>Painel Administrativo</h1>

    @if (session('sucesso'))
        <p><strong>{{ session('sucesso') }}</strong></p>
    @endif

    <p><strong>Total de produtos cadastrados na sessão:</strong> {{ count($listaCadastrados) }}</p>

    <h2>Quantidade por tipo</h2>
    <ul>
        @forelse ($listaPorTipo as $tipo => $quantidade)
            <li>{{ $tipo }}: {{ $quantidade }}</li>
        @empty
            <li>Nenhum produto cadastrado na sessão.</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit" @disabled(empty($listaCadastrados))>Limpar cadastros</button>
    </form>

    <p>
        <a href="{{ route('admin.ajuda') }}">Ajuda da área administrativa</a>
    </p>
@endsection