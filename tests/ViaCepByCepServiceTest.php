<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';


use Zanchi\ViaCep\Service\ViaCepGetByCepService;

class ViaCepByCepServiceTest
{
    private ViaCepGetByCepService $viaCepApiService;

    public function __construct()
    {
        $this->viaCepApiService = new ViaCepGetByCepService();
    }

    public function test()
    {
        $dto = new \Zanchi\ViaCep\Dtos\CepDto('90620225');
        $result = $this->viaCepApiService->execute($dto);

        if ($result) {
            echo "CEP: {$result->cep->formatted()}" . PHP_EOL;
            return;
        }

        echo "Error" . PHP_EOL;
    }
}

(new ViaCepByCepServiceTest())->test();