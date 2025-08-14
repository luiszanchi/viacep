<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Service;

use Zanchi\ViaCep\Dtos\CepDto;
use Zanchi\ViaCep\Dtos\ViaCepArray;
use Zanchi\ViaCep\Dtos\ViaCepDto;
use Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException;

class ViaCepGetBySearchService
{
    private ViaCepApiService $viaCepApiService;

    public function __construct()
    {
        $this->viaCepApiService = new ViaCepApiService();
    }

    /**
     * @throws ViaCepRequestInvalidException
     */
    public function execute(
        string $uf,
        string $cidade,
        string $logradouro
    ): ViaCepArray
    {
        if (strlen($uf) !== 2) {
            throw new \InvalidArgumentException('UF must be 2 characters long');
        }

        $uf = strtoupper($uf);

        if (strlen($cidade) < 3) {
            throw new \InvalidArgumentException('Cidade must be at least 3 characters long');
        }

        $cidade = str_replace(' ', '%20', $cidade);

        if (strlen($logradouro) < 3) {
            throw new \InvalidArgumentException('Logradouro must be at least 3 characters long');
        }

        $logradouro = str_replace(' ', '+', $logradouro);

        $result = $this->viaCepApiService->get(
            '/' . $uf . '/' . $cidade . '/' . $logradouro . '/json/'
        );

        return ViaCepArray::fromArray($result);
    }
}