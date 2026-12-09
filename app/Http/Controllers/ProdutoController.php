<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Feira\Produto;
use App\Domain\Feira\ProdutoPorPeso;
use App\Domain\Feira\ProdutoUnitario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class ProdutoController extends Controller
{
    private function criar(array $dados): Produto
    {
        if (! isset($dados['tipo'], $dados['nome'], $dados['preco'])) {
            throw new InvalidArgumentException('Dados incompletos para criar o produto.');
        }

        $nome = trim((string) $dados['nome']);
        $preco = (float) $dados['preco'];
        $categoria = filled($dados['categoria'] ?? null)
            ? mb_strtolower(trim((string) $dados['categoria']))
            : 'geral';
        $estoque = max(0, (int) ($dados['estoque'] ?? 0));

        return match ($dados['tipo']) {
            'peso' => new ProdutoPorPeso($nome, $preco, $categoria, $estoque),
            'unidade' => new ProdutoUnitario($nome, $preco, $categoria, $estoque),
            default => throw new InvalidArgumentException('Tipo de produto inválido.'),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new ProdutoPorPeso('Queijo coalho', 25.5, 'laticinios', 12),
            new ProdutoUnitario('Mel de abelha', 30.0, 'mel', 0),
            new ProdutoUnitario('Rapadura', 4.0, 'doces', 25),
            new ProdutoUnitario('Doce de leite', 15.0, 'doces', 8),
            new ProdutoPorPeso('Nata fresca', 10.0, 'laticinios', 5),
        ];

        $sessao = session('produtos', []);

        if (! is_array($sessao)) {
            return $fixos;
        }

        $cadastrados = [];

        foreach ($sessao as $dados) {
            if (! is_array($dados)) {
                continue;
            }

            try {
                $cadastrados[] = $this->criar($dados);
            } catch (Throwable) {
            }
        }

        return array_merge($fixos, $cadastrados);
    }

    public function index(): View
    {
        return view('produtos.index', [
            'produtos' => $this->itens(),
        ]);
    }

    public function show(int $indice): View
    {
        $itens = $this->itens();

        if ($indice < 0 || ! isset($itens[$indice])) {
            abort(404);
        }

        return view('produtos.show', [
            'id' => $indice,
            'produto' => $itens[$indice]->paraArray(),
        ]);
    }

    public function categoria(string $categoria): View
    {
        $alvo = mb_strtolower(trim($categoria));

        $filtrados = array_filter(
            $this->itens(),
            fn (Produto $produto) => mb_strtolower($produto->getCategoria()) === $alvo
        );

        if (empty($filtrados)) {
            abort(404);
        }

        return view('produtos.index', [
            'produtos' => $filtrados,
        ]);
    }

    public function json(): JsonResponse
    {
        $dados = array_map(
            fn (Produto $produto) => $produto->paraArray(),
            $this->itens()
        );

        return response()->json($dados);
    }

    public function showJson(int $id): JsonResponse
    {
        $itens = $this->itens();

        if ($id < 0 || ! isset($itens[$id])) {
            return response()->json([
                'erro' => "Produto $id não encontrado",
            ], 404);
        }

        return response()->json([
            'id' => $id,
            ...$itens[$id]->paraArray(),
        ], 200);
    }

    public function create(): View
    {
        return view('produtos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'tipo' => 'required|string|in:peso,unidade',
            'nome' => 'required|string|min:3|max:100',
            'preco' => 'required|numeric|gt:0|max:999999.99',
            'categoria' => 'nullable|string|min:2|max:50',
            'estoque' => 'nullable|integer|min:0|max:100000',
        ]);

        $dadosNormalizados = [
            'tipo' => $dados['tipo'],
            'nome' => trim($dados['nome']),
            'preco' => (float) $dados['preco'],
            'categoria' => filled($dados['categoria'] ?? null)
                ? mb_strtolower(trim($dados['categoria']))
                : 'geral',
            'estoque' => (int) ($dados['estoque'] ?? 0),
        ];

        try {
            $produto = $this->criar($dadosNormalizados);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['preco' => $e->getMessage()])->withInput();
        }

        session()->push('produtos', $dadosNormalizados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', "{$produto->getNome()} cadastrado!");
    }

    public function simular(Request $request, int $indice, float $quantidade = 1): View|JsonResponse
    {
        $itens = $this->itens();

        if ($indice < 0 || ! isset($itens[$indice])) {
            abort(404);
        }

        if ($quantidade <= 0) {
            if ($request->query('formato') === 'json') {
                return response()->json([
                    'erro' => 'A quantidade deve ser maior que zero.',
                ], 422);
            }

            abort(422, 'A quantidade deve ser maior que zero.');
        }

        $produto = $itens[$indice];

        try {
            $total = $produto->calcularPreco($quantidade);
        } catch (InvalidArgumentException $e) {
            if ($request->query('formato') === 'json') {
                return response()->json([
                    'erro' => $e->getMessage(),
                ], 422);
            }

            abort(422, $e->getMessage());
        }

        if ($request->query('formato') === 'json') {
            return response()->json([
                'produto' => $produto->getNome(),
                'quantidade' => $quantidade,
                'total' => $total,
            ]);
        }

        return view('produtos.simular', compact('indice', 'produto', 'quantidade', 'total'));
    }
}