@extends('layouts.app')

@section('titulo', 'Barracas da Feira')

@section('conteudo')
    <h1>Barracas da Feira Digital</h1>

    <ul>
        @forelse ($barracas ?? [] as $indice => $barraca)
            <li>
                <a href="{{ route('barracas.show', $indice) }}">
                    {{ $barraca['nome'] ?? 'Barraca sem nome' }}
                </a>
                — {{ $barraca['setor'] ?? 'Setor não informado' }} ({{ $barraca['feirante'] ?? 'Feirante não informado' }})
            </li>
        @empty
            <li>Nenhuma barraca cadastrada no momento.</li>
        @endforelse
    </ul>
@endsection