@extends('layouts.app')

@section('titulo', $barraca['nome'] ?? 'Detalhes da Barraca')

@section('conteudo')
    <h1>{{ $barraca['nome'] ?? 'Barraca sem nome' }}</h1>

    <p><strong>Código:</strong> {{ $id ?? '-' }}</p>
    <p><strong>Feirante responsável:</strong> {{ $barraca['feirante'] ?? 'Não informado' }}</p>
    <p><strong>Setor:</strong> {{ $barraca['setor'] ?? 'Não informado' }}</p>
    <p><strong>Especialidade:</strong> {{ $barraca['especialidade'] ?? 'Não informada' }}</p>

    <p>
        <a href="{{ route('barracas.index') }}">Voltar para a lista de barracas</a>
    </p>
@endsection