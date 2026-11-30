@extends('layouts.app')

@section('titulo', 'Sobre')

@section('conteudo')
    <h2>Sobre o Sistema</h2>
    <div class="card">
        <p>
            O <strong>Sistema de Gestão da Biblioteca do Campus</strong> foi desenvolvido para informatizar o controle do acervo bibliográfico e os empréstimos realizados pela comunidade acadêmica.
        </p>
        <p>
            O sistema gerencia o catálogo de obras (título, autor, ISBN e ano de publicação), o vínculo de membros (<strong>Alunos</strong> e <strong>Professores</strong>) e o histórico ativo de aluguéis e devoluções.
        </p>
    </div>
@endsection