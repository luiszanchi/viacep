<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Service;

use Zanchi\ViaCep\Dtos\CepDto;
use Zanchi\ViaCep\Dtos\ViaCepDto;
use Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException;

class ViaCepGetByCepService
{
    private ViaCepApiService $viaCepApiService;

    public function __construct()
    {
        $this->viaCepApiService = new ViaCepApiService();
    }

    /**
     * @param CepDto|string $cepDto
     * @throws ViaCepRequestInvalidException
     */
    public function execute($cepDto): ?ViaCepDto
    {
        $isValid = $cepDto instanceof CepDto || is_string($cepDto);

        if (! $isValid) {
            throw new \InvalidArgumentException('Invalid CepDto');
        }

        if (is_string($cepDto)) {
            $cepDto = new CepDto($cepDto);
        }

        $result = $this->viaCepApiService->get('/' . $cepDto->unformatted() . '/json/');

        if ($result && $result != '{}') {
            return ViaCepDto::fromArray($result);
        }

        return null;
    }
}