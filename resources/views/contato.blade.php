@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h2>Contato</h2>
    <div class="card">
        <p>
            Para dúvidas sobre empréstimos, devoluções ou cadastro de membros, entre em contato pelo e-mail
            <strong>biblioteca@campus.edu.br</strong> ou pelo telefone <strong>(88) 3421-0000</strong>.
        </p>
        <p>
            <a href="{{ route('sobre') }}">Saiba mais sobre o sistema</a>
        </p>
    </div>
@endsection