@extends('layouts.app')

@section('titulo', 'Simular preço | ' . $produto->getNome())

@section('conteudo')
    <h1>Simulação de preço: {{ $produto->getNome() }}</h1>

    <p><strong>Tipo:</strong> {{ $produto->tipo() }}</p>
    <p><strong>Preço base:</strong> R$ {{ number_format((float) $produto->getPreco(), 2, ',', '.') }}</p>
    <p><strong>Quantidade simulada:</strong> {{ (float) ($quantidade ?? 1) }}</p>
    <p><strong>Total:</strong> R$ {{ number_format((float) ($total ?? 0), 2, ',', '.') }}</p>

    <p>
        <a href="{{ route('produtos.show', $indice ?? 0) }}">Voltar ao produto</a> |
        <a href="{{ route('produtos.index') }}">Lista de produtos</a>
    </p>
@endsection