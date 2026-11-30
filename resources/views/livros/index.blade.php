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
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($livros as $livro)
                <tr>
                    <td>{{ $livro['isbn'] }}</td>
                    <td>{{ $livro['titulo'] }}</td>
                    <td>{{ $livro['autor'] }}</td>
                    <td>{{ $livro['ano'] }}</td>
                    <td>
                        @if ($livro['ano'] >= 2023)
                            <span class="destaque">Destaque</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum livro cadastrado no acervo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection