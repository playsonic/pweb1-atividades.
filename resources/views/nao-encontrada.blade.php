@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>Essa página não existe na Feira</h1>
    <p>Use o menu acima para voltar ou acesse a <a href="{{ route('inicio') }}">página inicial</a>.</p>
@endsection