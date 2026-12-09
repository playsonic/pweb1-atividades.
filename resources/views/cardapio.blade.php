@extends('layouts.app')

@section('titulo', 'Cardápio')

@section('conteudo')
    @php
        $listaPratos = is_array($pratos ?? null) ? $pratos : [];
    @endphp

    <h1>Cardápio</h1>
    <p>{{ count($listaPratos) }} {{ count($listaPratos) === 1 ? 'prato disponível' : 'pratos disponíveis' }} hoje</p>

    <ul>
        @forelse ($listaPratos as $prato)
            <li>
                {{ $prato['nome'] ?? 'Prato sem nome' }} — R$ {{ number_format((float) ($prato['preco'] ?? 0), 2, ',', '.') }}
            </li>
        @empty
            <li>Cardápio do dia ainda não definido.</li>
        @endforelse
    </ul>
@endsection