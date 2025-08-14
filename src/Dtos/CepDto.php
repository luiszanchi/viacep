<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Dtos;

class CepDto
{
    private string $cep;

    public function __construct(
        string $cep
    )
    {
        $this->cep = $this->sanitize($cep);
    }

    private function sanitize(string $value): string
    {
        return preg_replace('/[^0-9]/', '', $value);
    }

    private function validate()
    {
        if (strlen($this->cep) !== 8) {
            throw new \InvalidArgumentException('CEP must be 8 characters long');
        }
    }

    public function unformatted(): string
    {
        return $this->cep;
    }

    public function formatted(): string
    {
        return preg_replace('/(\d{5})(\d{3})/', '$1-$2', $this->cep);
    }
}