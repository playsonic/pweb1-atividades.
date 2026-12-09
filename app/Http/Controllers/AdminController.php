<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function painel(): View
    {
        $sessao = session('produtos', []);
        $cadastrados = is_array($sessao)
            ? array_values(array_filter($sessao, fn ($item) => is_array($item)))
            : [];

        $tiposValidos = array_filter(
            array_column($cadastrados, 'tipo'),
            fn ($tipo) => is_string($tipo) && $tipo !== ''
        );

        $porTipo = array_count_values($tiposValidos);

        return view('admin.painel', compact('cadastrados', 'porTipo'));
    }

    public function limpar(): RedirectResponse
    {
        session()->forget('produtos');

        return redirect()
            ->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}