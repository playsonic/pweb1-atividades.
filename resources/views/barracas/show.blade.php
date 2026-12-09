@extends('layouts.app')

@section('titulo', $barraca['nome'])

@section('conteudo')
    <h1>{{ $barraca['nome'] }}</h1>

    <p><strong>Código:</strong> {{ $id }}</p>
    <p><strong>Feirante responsável:</strong> {{ $barraca['feirante'] }}</p>
    <p><strong>Setor:</strong> {{ $barraca['setor'] }}</p>
    <p><strong>Especialidade:</strong> {{ $barraca['especialidade'] }}</p>

    <p>
        <a href="{{ route('barracas.index') }}">Voltar para a lista de barracas</a>
    </p>
@endsection