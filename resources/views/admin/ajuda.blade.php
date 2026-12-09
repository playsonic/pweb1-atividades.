@extends('layouts.app')

@section('titulo', 'Ajuda Administrativa')

@section('conteudo')
    <h1>Ajuda — Área Administrativa</h1>
    <p>
        Os produtos adicionados pelo formulário de cadastro ficam armazenados temporariamente na sessão atual.
    </p>
    <p>
        Use o botão <strong>Limpar cadastros</strong> no painel para remover todos os itens da sessão e manter apenas os produtos fixos da feira.
    </p>

    <p>
        <a href="{{ route('admin.painel') }}">Voltar ao painel</a>
    </p>
@endsection