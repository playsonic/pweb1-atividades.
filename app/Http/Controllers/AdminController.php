<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function painel()
    {
        $cadastrados = session('produtos', []);
        $porTipo = array_count_values(array_column($cadastrados, 'tipo'));

        return view('admin.painel', compact('cadastrados', 'porTipo'));
    }

    public function limpar()
    {
        session()->forget('produtos');

        return redirect()
            ->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}
