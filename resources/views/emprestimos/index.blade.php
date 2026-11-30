@extends('layouts.app')

@section('titulo', 'Empréstimos')

@section('conteudo')
    <h2>Empréstimos Registrados</h2>

    @if (session('sucesso'))
        <div class="sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    <p class="acoes-topo">
        <a href="{{ route('emprestimos.create') }}" class="btn">+ Novo Empréstimo</a>
    </p>

    @if (empty($emprestimos))
        <div class="card">
            <p>Nenhum empréstimo registrado no momento.</p>
        </div>
    @else
        <table class="tabela">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Livro</th>
                    <th>Membro</th>
                    <th>Matrícula</th>
                    <th>Devolução Prevista</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($emprestimos as $indice => $emprestimo)
                    <tr>
                        <td>{{ $indice }}</td>
                        <td>{{ $emprestimo->getLivro()->getTitulo() }} ({{ $emprestimo->getLivro()->getIsbn() }})</td>
                        <td>{{ $emprestimo->getMembro() }}</td>
                        <td>{{ $emprestimo->getMatricula() }}</td>
                        <td><span class="destaque">{{ $emprestimo->getDataDevolucao() }}</span></td>
                        <td>
                            <a href="{{ route('emprestimos.show', $indice) }}" class="btn-link">Detalhes</a>
                            |
                            <form method="POST" action="{{ route('emprestimos.destroy', $indice) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection