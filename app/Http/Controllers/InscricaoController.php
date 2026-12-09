<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InscricaoController extends Controller
{
    public function create(): View
    {
        return view('inscricao');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => 'required|string|min:3|max:100',
            'email' => 'required|string|email|max:150',
            'produto' => 'required|string|min:2|max:100',
            'quantidade' => 'required|integer|min:1|max:10000',
            'telefone' => 'nullable|digits:11',
        ], [
            'telefone.digits' => 'O telefone deve conter apenas números (11 dígitos com DDD).',
        ]);

        $nome = trim($dados['nome']);
        $produto = trim($dados['produto']);

        return redirect()
            ->route('inscricao.create')
            ->with(
                'sucesso',
                "Inscrição recebida: {$nome} vai trazer {$dados['quantidade']} de {$produto}."
            );
    }
}