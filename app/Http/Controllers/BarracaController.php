<?php

namespace App\Http\Controllers;

class BarracaController extends Controller
{
    private function barracas(): array
    {
        return [
            [
                'nome' => 'Barraca do Sertão',
                'feirante' => 'Seu Antônio',
                'setor' => 'Laticínios',
                'especialidade' => 'Queijo coalho e nata fresca',
            ],
            [
                'nome' => 'Apiário Serra Branca',
                'feirante' => 'Dona Maria',
                'setor' => 'Mel e Derivados',
                'especialidade' => 'Mel de abelha silvestre e própolis',
            ],
            [
                'nome' => 'Engenho Doce',
                'feirante' => 'José Carlos',
                'setor' => 'Doces Regionais',
                'especialidade' => 'Rapadura, alfenim e doce de leite',
            ],
        ];
    }

    public function index()
    {
        return view('barracas.index', [
            'barracas' => $this->barracas(),
        ]);
    }

    public function show(int $id)
    {
        $barracas = $this->barracas();

        if (! isset($barracas[$id])) {
            abort(404);
        }

        return view('barracas.show', [
            'id' => $id,
            'barraca' => $barracas[$id],
        ]);
    }
}