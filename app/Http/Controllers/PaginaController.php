<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PaginaController extends Controller
{
    public function inicio(): View
    {
        return view('home');
    }

    public function sobre(): View
    {
        return view('sobre');
    }

    public function contato(): View
    {
        return view('contato');
    }
}