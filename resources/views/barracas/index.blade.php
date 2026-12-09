@extends('layouts.app')

@section('titulo', 'Barracas da Feira')

@section('conteudo')
    <h1>Barracas da Feira Digital</h1>

    <ul>
        @foreach ($barracas as $indice => $barraca)
            <li>
                <a href="{{ route('barracas.show', $indice) }}">
                    {{ $barraca['nome'] }}
                </a>
                — {{ $barraca['setor'] }} ({{ $barraca['feirante'] }})
            </li>
        @endforeach
    </ul>
@endsection