@extends('layouts.app')

@section('titulo', 'Acervo de Livros')

@section('conteudo')
    <h2>Acervo de Livros</h2>

    <table class="tabela">
        <thead>
            <tr>
                <th>ISBN</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Ano</th>
                <th>Formato (Polimorfismo)</th>
                <th>Destaque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($livros as $livro)
                <tr>
                    <td>{{ $livro->getIsbn() }}</td>
                    <td>{{ $livro->getTitulo() }}</td>
                    <td>{{ $livro->getAutor() }}</td>
                    <td>{{ $livro->getAno() }}</td>
                    <td>{{ $livro->getFormato() }}</td>
                    <td>
                        @if ($livro->getAno() >= 2023)
                            <span class="destaque">Recente</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('livros.show', $livro->getId()) }}">Detalhes</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Nenhum livro cadastrado no acervo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection