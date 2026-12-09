@extends('layouts.app')

@section('titulo', 'Simular preço | ' . $produto->getNome())

@section('conteudo')
    <h1>Simulação de preço: {{ $produto->getNome() }}</h1>

    <p><strong>Tipo:</strong> {{ $produto->tipo() }}</p>
    <p><strong>Preço base:</strong> R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</p>
    <p><strong>Quantidade simulada:</strong> {{ $quantidade }}</p>
    <p><strong>Total:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>

    <p>
        <a href="{{ route('produtos.show', $indice) }}">Voltar ao produto</a> |
        <a href="{{ route('produtos.index') }}">Lista de produtos</a>
    </p>
@endsection