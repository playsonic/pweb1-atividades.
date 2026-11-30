<?php

namespace App\Domain;

class LivroDigital extends Livro
{
    public function __construct(
        int $id,
        string $isbn,
        string $titulo,
        string $autor,
        int $ano,
        private string $arquivoFormato,
        private float $tamanhoMb
    ) {
        parent::__construct($id, $isbn, $titulo, $autor, $ano);
    }

    public function getArquivoFormato(): string
    {
        return $this->arquivoFormato;
    }

    public function getTamanhoMb(): float
    {
        return $this->tamanhoMb;
    }

    public function getFormato(): string
    {
        return "Digital ({$this->arquivoFormato} — {$this->tamanhoMb} MB)";
    }
}