<?php

namespace Zanchi\ViaCep\Dtos;

class ViaCepDto implements \JsonSerializable
{
    public ?CepDto $cep;
    public ?string $logradouro;
    public ?string $complemento;
    public ?string $unidade;
    public ?string $bairro;
    public ?string $localidade;
    public ?string $uf;
    public ?string $estado;
    public ?string $regiao;
    public ?string $ibge;
    public ?string $gia;
    public ?string $ddd;
    public ?string $siafi;

    public function __construct(
        ?CepDto $cep = null,
        ?string $logradouro = null,
        ?string $complemento = null,
        ?string $unidade = null,
        ?string $bairro = null,
        ?string $localidade = null,
        ?string $uf = null,
        ?string $estado = null,
        ?string $regiao = null,
        ?string $ibge = null,
        ?string $gia = null,
        ?string $ddd = null,
        ?string $siafi = null
    )
    {
        $this->cep = $cep;
        $this->logradouro = $logradouro;
        $this->complemento = $complemento;
        $this->unidade = $unidade;
        $this->bairro = $bairro;
        $this->localidade = $localidade;
        $this->uf = $uf;
        $this->estado = $estado;
        $this->regiao = $regiao;
        $this->ibge = $ibge;
        $this->gia = $gia;
        $this->ddd = $ddd;
        $this->siafi = $siafi;

        if (strlen($this->uf) > 2) {
            throw new \InvalidArgumentException('UF must be 2 characters long');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            new CepDto(
                self::safeString($data, 'cep')
            ),
            self::safeString($data, 'logradouro'),
            self::safeString($data, 'complemento'),
            self::safeString($data, 'unidade'),
            self::safeString($data, 'bairro'),
            self::safeString($data, 'localidade'),
            self::safeString($data, 'uf'),
            self::safeString($data, 'estado'),
            self::safeString($data, 'regiao'),
            self::safeString($data, 'ibge'),
            self::safeString($data, 'gia'),
            self::safeString($data, 'ddd'),
            self::safeString($data, 'siafi')
        );
    }

    public static function fromJson(string $json): self
    {
        $decoded = json_decode($json, true);

        if (! is_array($decoded)) {
            $decoded = [];
        }

        return self::fromArray($decoded);
    }

    public function toArray(): array
    {
        return [
            'cep' => $this->cep->formatted(),
            'logradouro' => $this->logradouro,
            'complemento' => $this->complemento,
            'unidade' => $this->unidade,
            'bairro' => $this->bairro,
            'localidade' => $this->localidade,
            'uf' => $this->uf,
            'estado' => $this->estado,
            'regiao' => $this->regiao,
            'ibge' => $this->ibge,
            'gia' => $this->gia,
            'ddd' => $this->ddd,
            'siafi' => $this->siafi,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    private static function safeString(array $data, string $key): ?string
    {
        if (!array_key_exists($key, $data)) {
            return null;
        }

        $value = $data[$key];

        if (is_scalar($value) || (is_object($value) && method_exists($value, '__toString'))) {
            return (string)$value;
        }

        return null;
    }
}
