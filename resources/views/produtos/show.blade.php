@extends('layouts.app')

@section('titulo', $produto['nome'])

@section('conteudo')
    <h1>{{ $produto['nome'] }}</h1>
    <p>Código: {{ $id }}</p>
    <p>Categoria: {{ $produto['categoria'] }}</p>
    <p>Preço: R$ {{ number_format($produto['preco'], 2, ',', '.') }}</p>
    <p>
        Estoque:
        @if ($produto['estoque'] === 0)
            Esgotado
        @else
            {{ $produto['estoque'] }} unidades
        @endif
    </p>

    <h2>Simular compra</h2>
    <ul>
        <li><a href="{{ route('produtos.simular', ['indice' => $id, 'quantidade' => 1]) }}">Simular 1</a></li>
        <li><a href="{{ route('produtos.simular', ['indice' => $id, 'quantidade' => 2]) }}">Simular 2</a></li>
        <li><a href="{{ route('produtos.simular', ['indice' => $id, 'quantidade' => 5]) }}">Simular 5</a></li>
    </ul>

    <a href="{{ route('produtos.index') }}">Voltar</a>
@endsection