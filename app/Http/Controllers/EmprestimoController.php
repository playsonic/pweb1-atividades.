<?php

namespace App\Http\Controllers;

use App\Domain\Emprestimo;
use App\Domain\Livro;
use App\Domain\LivroDigital;
use App\Domain\LivroFisico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmprestimoController extends Controller
{
    private function montarAcervo(): array
    {
        $acervoBase = [
            new LivroFisico(1, '978-1', 'Aprenda PHP', 'João Dev', 2023, 'Estante A-01', 320),
            new LivroDigital(2, '978-2', 'Banco de Dados', 'Maria Silva', 2021, 'PDF', 14.5),
            new LivroFisico(3, '978-3', 'Raspberry Pi', 'Carlos Silva', 2019, 'Estante B-04', 240),
            new LivroDigital(4, '978-6', 'Python para Iniciantes', 'Wilson Oliveira', 2022, 'EPUB', 8.2),
            new LivroFisico(5, '978-7', 'Banco de Dados 2', 'Maria Silva', 2025, 'Estante A-03', 410),
        ];

        $cadastrados = [];

        foreach (session('cadastrados', []) as $item) {
            if ($item instanceof Livro) {
                $cadastrados[] = $item;
            } elseif (
                is_array($item) &&
                isset($item['isbn'], $item['titulo'], $item['autor'], $item['ano'], $item['estante'], $item['paginas'])
            ) {
                $cadastrados[] = new LivroFisico(
                    (int) ($item['id'] ?? (count($acervoBase) + count($cadastrados) + 1)),
                    $item['isbn'],
                    $item['titulo'],
                    $item['autor'],
                    (int) $item['ano'],
                    $item['estante'],
                    (int) $item['paginas']
                );
            }
        }

        return array_merge($acervoBase, $cadastrados);
    }

    private function buscarLivroPorId(int $id): ?Livro
    {
        foreach ($this->montarAcervo() as $livro) {
            if ($livro->getId() === $id) {
                return $livro;
            }
        }

        return null;
    }

    private function montarEmprestimos(): array
    {
        $emprestimos = [];

        foreach (session('emprestimos', []) as $indice => $dados) {
            if (!is_array($dados) || !isset($dados['livro_id'])) {
                continue;
            }

            $livro = $this->buscarLivroPorId((int) $dados['livro_id']);

            if ($livro !== null) {
                $emprestimos[$indice] = new Emprestimo(
                    $livro,
                    $dados['membro'],
                    $dados['matricula'],
                    $dados['data_emprestimo'],
                    $dados['data_devolucao']
                );
            }
        }

        return $emprestimos;
    }

    private function validarDados(Request $request): array
    {
        $idsValidos = array_map(
            fn (Livro $livro) => $livro->getId(),
            $this->montarAcervo()
        );

        return $request->validate(
            [
                'livro_id'        => ['required', 'integer', 'in:' . implode(',', $idsValidos)],
                'membro'          => ['required', 'string', 'min:3'],
                'matricula'       => ['required', 'string', 'min:4'],
                'data_emprestimo' => ['required', 'date'],
                'data_devolucao'  => ['required', 'date', 'after_or_equal:data_emprestimo'],
            ],
            [
                'required'       => 'O campo :attribute é obrigatório.',
                'in'             => 'Selecione um livro válido do acervo.',
                'min.string'     => 'O campo :attribute deve ter no mínimo :min caracteres.',
                'date'           => 'O campo :attribute deve ser uma data válida.',
                'after_or_equal' => 'A data de devolução deve ser igual ou posterior à data do empréstimo.',
            ],
            [
                'livro_id'        => 'livro',
                'membro'          => 'nome do membro',
                'matricula'       => 'matrícula',
                'data_emprestimo' => 'data do empréstimo',
                'data_devolucao'  => 'data de devolução',
            ]
        );
    }

    public function index(): View
    {
        return view('emprestimos.index', [
            'emprestimos' => $this->montarEmprestimos(),
        ]);
    }

    public function create(): View
    {
        return view('emprestimos.create', [
            'livros' => $this->montarAcervo(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validarDados($request);

        session()->push('emprestimos', [
            'livro_id'        => (int) $dados['livro_id'],
            'membro'          => $dados['membro'],
            'matricula'       => $dados['matricula'],
            'data_emprestimo' => $dados['data_emprestimo'],
            'data_devolucao'  => $dados['data_devolucao'],
        ]);

        return redirect()
            ->route('emprestimos.index')
            ->with('sucesso', 'Empréstimo registrado com sucesso!');
    }

    public function show(string $id): View
    {
        if (!ctype_digit($id)) {
            abort(404);
        }

        $indice = (int) $id;
        $emprestimos = $this->montarEmprestimos();

        if (!array_key_exists($indice, $emprestimos)) {
            abort(404);
        }

        return view('emprestimos.show', [
            'indice'     => $indice,
            'emprestimo' => $emprestimos[$indice],
        ]);
    }

    public function edit(string $id): View
    {
        if (!ctype_digit($id)) {
            abort(404);
        }

        $indice = (int) $id;
        $emprestimos = $this->montarEmprestimos();

        if (!array_key_exists($indice, $emprestimos)) {
            abort(404);
        }

        return view('emprestimos.edit', [
            'indice'     => $indice,
            'emprestimo' => $emprestimos[$indice],
            'livros'     => $this->montarAcervo(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (!ctype_digit($id)) {
            abort(404);
        }

        $indice = (int) $id;
        $registros = session('emprestimos', []);

        if (!array_key_exists($indice, $registros)) {
            abort(404);
        }

        $dados = $this->validarDados($request);

        $registros[$indice] = [
            'livro_id'        => (int) $dados['livro_id'],
            'membro'          => $dados['membro'],
            'matricula'       => $dados['matricula'],
            'data_emprestimo' => $dados['data_emprestimo'],
            'data_devolucao'  => $dados['data_devolucao'],
        ];

        session()->put('emprestimos', $registros);

        return redirect()
            ->route('emprestimos.index')
            ->with('sucesso', 'Empréstimo atualizado com sucesso!');
    }

    public function destroy(string $id): RedirectResponse
    {
        if (!ctype_digit($id)) {
            abort(404);
        }

        $indice = (int) $id;
        $registros = session('emprestimos', []);

        if (!array_key_exists($indice, $registros)) {
            abort(404);
        }

        unset($registros[$indice]);
        session()->put('emprestimos', array_values($registros));

        return redirect()
            ->route('emprestimos.index')
            ->with('sucesso', 'Empréstimo excluído com sucesso!');
    }
}