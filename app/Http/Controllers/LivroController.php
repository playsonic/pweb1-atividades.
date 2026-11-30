<?php

namespace App\Http\Controllers;

use App\Domain\Livro;
use App\Domain\LivroDigital;
use App\Domain\LivroFisico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivroController extends Controller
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

    public function index(): View
    {
        $livros = $this->montarAcervo();

        return view('livros.index', ['livros' => $livros]);
    }

    public function create(): View
    {
        return view('livros.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate(
            [
                'isbn'    => 'required|min:3',
                'titulo'  => 'required|min:3',
                'autor'   => 'required|min:3',
                'ano'     => 'required|integer|min:1500|max:2026',
                'estante' => 'required|min:2',
                'paginas' => 'required|integer|min:1',
            ],
            [
                'required'    => 'O campo :attribute é obrigatório.',
                'integer'     => 'O campo :attribute deve ser um número inteiro.',
                'min.string'  => 'O campo :attribute deve ter no mínimo :min caracteres.',
                'min.numeric' => 'O campo :attribute deve ser no mínimo :min.',
                'max.numeric' => 'O campo :attribute não pode ser maior que :max.',
            ],
            [
                'isbn'    => 'ISBN',
                'titulo'  => 'título',
                'autor'   => 'autor',
                'ano'     => 'ano de publicação',
                'estante' => 'estante',
                'paginas' => 'número de páginas',
            ]
        );

        $proximoId = count($this->montarAcervo()) + 1;

        session()->push('cadastrados', [
            'id'      => $proximoId,
            'isbn'    => $dados['isbn'],
            'titulo'  => $dados['titulo'],
            'autor'   => $dados['autor'],
            'ano'     => (int) $dados['ano'],
            'estante' => $dados['estante'],
            'paginas' => (int) $dados['paginas'],
        ]);

        return redirect()
            ->route('livros.index')
            ->with('sucesso', 'Livro cadastrado com sucesso!');
    }

    public function show(int $id): View
    {
        foreach ($this->montarAcervo() as $livro) {
            if ($livro->getId() === $id) {
                return view('livros.show', ['livro' => $livro]);
            }
        }

        abort(404);
    }
}