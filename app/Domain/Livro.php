<?php

namespace App\Domain;

class Livro
{
    public function __construct(
        protected int $id,
        protected string $isbn,
        protected string $titulo,
        protected string $autor,
        protected int $ano
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getAno(): int
    {
        return $this->ano;
    }

    public function getFormato(): string
    {
        return 'Exemplar padrão do acervo';
    }
}