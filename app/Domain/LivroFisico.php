<?php

namespace App\Domain;

class LivroFisico extends Livro
{
    public function __construct(
        int $id,
        string $isbn,
        string $titulo,
        string $autor,
        int $ano,
        private string $estante,
        private int $paginas
    ) {
        parent::__construct($id, $isbn, $titulo, $autor, $ano);
    }

    public function getEstante(): string
    {
        return $this->estante;
    }

    public function getPaginas(): int
    {
        return $this->paginas;
    }

    public function getFormato(): string
    {
        return "Físico ({$this->paginas} págs. — {$this->estante})";
    }
}