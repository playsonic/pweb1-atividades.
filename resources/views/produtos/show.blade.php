@extends('layouts.app')

@section('titulo', $produto['nome'] ?? 'Detalhes do Produto')

@section('conteudo')
    @php
        $estoque = (int) ($produto['estoque'] ?? 0);
    @endphp

    <h1>{{ $produto['nome'] ?? 'Produto sem nome' }}</h1>
    <p>Código: {{ $id ?? '-' }}</p>
    <p>Categoria: {{ $produto['categoria'] ?? 'geral' }}</p>
    <p>Preço: R$ {{ number_format((float) ($produto['preco'] ?? 0), 2, ',', '.') }}</p>
    <p>
        Estoque:
        @if ($estoque <= 0)
            <strong>Esgotado</strong>
        @else
            {{ $estoque }} {{ $estoque === 1 ? 'unidade' : 'unidades' }}
        @endif
    </p>

    <h2>Simular compra</h2>
    <ul>
        <li><a href="{{ route('produtos.simular', ['indice' => $id ?? 0, 'quantidade' => 1]) }}">Simular 1</a></li>
        <li><a href="{{ route('produtos.simular', ['indice' => $id ?? 0, 'quantidade' => 2]) }}">Simular 2</a></li>
        <li><a href="{{ route('produtos.simular', ['indice' => $id ?? 0, 'quantidade' => 5]) }}">Simular 5</a></li>
    </ul>

    <p>
        <a href="{{ route('produtos.index') }}">Voltar</a>
    </p>
@endsection