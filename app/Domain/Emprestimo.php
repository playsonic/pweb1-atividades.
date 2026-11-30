<?php

namespace App\Domain;

class Emprestimo
{
    private Livro $livro;
    private string $membro;
    private string $matricula;
    private string $dataEmprestimo;
    private string $dataDevolucao;

    public function __construct(
        Livro $livro,
        string $membro,
        string $matricula,
        string $dataEmprestimo,
        string $dataDevolucao
    ) {
        $this->livro = $livro;
        $this->membro = $membro;
        $this->matricula = $matricula;
        $this->dataEmprestimo = $dataEmprestimo;
        $this->dataDevolucao = $dataDevolucao;
    }

    public function getLivro(): Livro
    {
        return $this->livro;
    }

    public function getMembro(): string
    {
        return $this->membro;
    }

    public function getMatricula(): string
    {
        return $this->matricula;
    }

    public function getDataEmprestimo(): string
    {
        return $this->dataEmprestimo;
    }

    public function getDataDevolucao(): string
    {
        return $this->dataDevolucao;
    }
}