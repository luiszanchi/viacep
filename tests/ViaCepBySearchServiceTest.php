<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Tests;
require_once __DIR__ . '/../vendor/autoload.php';


use Zanchi\ViaCep\Service\ViaCepApiService;
use Zanchi\ViaCep\Service\ViaCepGetByCepService;
use Zanchi\ViaCep\Service\ViaCepGetBySearchService;

class ViaCepBySearchServiceTest
{
    private ViaCepGetBySearchService $viaCepGetBySearchService;

    public function __construct()
    {
        $this->viaCepGetBySearchService = new ViaCepGetBySearchService();
    }

    public function test()
    {
        $result = $this->viaCepGetBySearchService->execute('RS', 'Porto Alegre', 'São Manoel');

        if (count($result) > 0) {
            print_r($result->jsonSerialize());
            echo PHP_EOL;
            return;
        }

        echo "Error" . PHP_EOL;
    }
}

(new ViaCepBySearchServiceTest())->test();