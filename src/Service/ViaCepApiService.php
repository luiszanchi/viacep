<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Service;

use Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException;

class ViaCepApiService
{
    private string $baseUrl = 'https://viacep.com.br/ws';
    private int $timeout = 10;
    private int $connectTimeout = 5;
    private string $userAgent = 'ViaCepClient/1.0 (+https://example.com)';

    public function __construct()
    {
    }

    /**
     * @throws ViaCepRequestInvalidException
     */
    public function get(string $route): array
    {
        $ch = curl_init();

        if ($ch === false) {
            throw new \RuntimeException('Falha ao inicializar cURL.');
        }

        $url = $this->baseUrl . $route;

        $headers = [
            'Accept: application/json',
        ];

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_ENCODING => '', // aceita gzip/deflate automaticamente
        ]);

        $responseBody = curl_exec($ch);

        if ($responseBody === false) {
            $err = curl_error($ch);
            $code = curl_errno($ch);
            curl_close($ch);

            var_dump($err);
            throw new ViaCepRequestInvalidException(sprintf('Erro cURL (%d): %s', $code, $err));
        }

        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new ViaCepRequestInvalidException(sprintf('HTTP %d ao acessar %s', $httpCode, $url));
        }

        $decoded = json_decode($responseBody, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ViaCepRequestInvalidException('Falha ao decodificar JSON: ' . json_last_error_msg());
        }

        if (! is_array($decoded)) {
            return [];
        }

        return $decoded;

    }

}