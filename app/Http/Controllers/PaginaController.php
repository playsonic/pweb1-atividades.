<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginaController extends Controller
{
    public function inicio(): View
    {
        return view('inicio', [
            'sistema' => 'Feira Digital',
            'tema' => 'Tema 01: venda de produtos da feira',
        ]);
    }

    public function contato(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'mensagem' => 'required|string|min:10|max:2000',
            ]);

            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}