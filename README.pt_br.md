# ViaCEP PHP (Zanchi\ViaCep)

Utilitários simples para consumir a API pública do ViaCEP (https://viacep.com.br/).

Este pacote expõe dois serviços principais para consulta de endereços e dois DTOs para representar os dados retornados.

- Serviços:
  - Zanchi\ViaCep\Service\ViaCepGetByCepService
  - Zanchi\ViaCep\Service\ViaCepGetBySearchService
- DTOs:
  - Zanchi\ViaCep\Dtos\CepDto
  - Zanchi\ViaCep\Dtos\ViaCepDto e Zanchi\ViaCep\Dtos\ViaCepArray (coleção)


## Requisitos
- PHP ^7.4
- Extensões: ext-json, ext-curl

Instalado via Composer, o autoload PSR-4 já é configurado (namespace raiz: `Zanchi\\ViaCep\\`).


## Como funciona (visão geral)
- ViaCepGetByCepService: consulta um único CEP (e.g. 01001-000) e retorna um ViaCepDto ou null quando não encontrado.
- ViaCepGetBySearchService: pesquisa por UF + cidade + logradouro e retorna uma coleção ViaCepArray com 0..N resultados (cada um é um ViaCepDto).
- CepDto: encapsula um CEP, com métodos de formatação (com/sem hífen). O valor é sanitizado para manter apenas dígitos.

Exceções relevantes:
- Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException: problemas na requisição HTTP ou no parsing de JSON.
- \InvalidArgumentException: validações de entrada (por exemplo, UF inválida, strings muito curtas, tipo incorreto de parâmetro).


## Serviço: ViaCepGetByCepService
Namespace: `Zanchi\\ViaCep\\Service\\ViaCepGetByCepService`

Assinatura principal:
- `public function execute(CepDto|string $cepDto): ?ViaCepDto`

Regras/validações:
- Aceita um `CepDto` ou uma `string` com o CEP.
- Se for `string`, será criada uma instância de `CepDto` internamente (a string é sanitizada para conter apenas dígitos).
- Em caso de erro na chamada HTTP/JSON, será lançada `ViaCepRequestInvalidException`.

Retorno:
- `ViaCepDto` quando o CEP for encontrado.
- `null` quando a API retornar vazio (não encontrado).

Exemplo de uso:

```php
use Zanchi\ViaCep\Service\ViaCepGetByCepService;
use Zanchi\ViaCep\Dtos\CepDto;

$service = new ViaCepGetByCepService();

// Opção 1: passando string
$dto = $service->execute('01001-000');

// Opção 2: passando CepDto
//$dto = $service->execute(new CepDto('01001000'));

if ($dto !== null) {
    echo $dto->logradouro . PHP_EOL;           // Praça da Sé
    echo $dto->bairro . PHP_EOL;               // Sé
    echo $dto->localidade . ' - ' . $dto->uf;  // São Paulo - SP
}
```


## Serviço: ViaCepGetBySearchService
Namespace: `Zanchi\\ViaCep\\Service\\ViaCepGetBySearchService`

Assinatura principal:
- `public function execute(string $uf, string $cidade, string $logradouro): ViaCepArray`

Regras/validações:
- `uf` deve ter exatamente 2 caracteres; é convertido para maiúsculas.
- `cidade` deve ter ao menos 3 caracteres; espaços são codificados para `%20`.
- `logradouro` deve ter ao menos 3 caracteres; espaços são convertidos para `+`.
- Em caso de erro na chamada HTTP/JSON, será lançada `ViaCepRequestInvalidException`.

Retorno:
- `ViaCepArray`, uma coleção (Countable, ArrayAccess, JsonSerializable) contendo `ViaCepDto`.

Exemplo de uso:

```php
use Zanchi\ViaCep\Service\ViaCepGetBySearchService;

$service = new ViaCepGetBySearchService();
$resultados = $service->execute('SP', 'São Paulo', 'Praça da Sé');

echo 'Total: ' . count($resultados) . PHP_EOL;

foreach ($resultados->all() as $item) { // $item é ViaCepDto
    echo $item->logradouro . ' - ' . $item->bairro . ' - ' . $item->localidade . '/' . $item->uf . PHP_EOL;
}

// Também é possível acessar por índice:
//$primeiro = $resultados[0] ?? null;
```


## DTO: CepDto
Namespace: `Zanchi\\ViaCep\\Dtos\\CepDto`

Responsabilidade:
- Encapsular um CEP e oferecer utilitários de formatação.

Comportamento importante:
- O construtor sanitiza a entrada, mantendo apenas dígitos (remove pontos, hífen, espaços etc.).
- Métodos:
  - `unformatted(): string` — retorna somente os 8 dígitos (ex.: "01001000").
  - `formatted(): string` — retorna no formato padrão com hífen (ex.: "01001-000").

Observação:
- A classe possui uma rotina de validação interna para tamanho (8 dígitos), mas atualmente a verificação explícita não é invocada fora da classe. Ao usar os serviços, caso o CEP seja inválido, a API poderá não retornar resultado.

Exemplo rápido:

```php
use Zanchi\ViaCep\Dtos\CepDto;

$cep = new CepDto('01001-000');
echo $cep->unformatted(); // 01001000
echo $cep->formatted();   // 01001-000
```


## DTOs: ViaCepDto e ViaCepArray
- `ViaCepDto` representa o payload de um endereço retornado pela API ViaCEP. Campos típicos: `cep` (como CepDto), `logradouro`, `bairro`, `localidade`, `uf`, `ibge`, etc.
  - Fábricas: `ViaCepDto::fromArray(array $data)`, `ViaCepDto::fromJson(string $json)`.
  - Serialização: `toArray()` e `jsonSerialize()`.
- `ViaCepArray` é uma coleção de `ViaCepDto`.
  - Fábrica: `ViaCepArray::fromArray(array $data)` (normalmente o array que a API retorna na busca por logradouro).
  - Métodos: `count()`, `all()`, acesso via índice (`$lista[0]`), e `jsonSerialize()`.


## Tratamento de erros
- Falhas de rede, HTTP fora de 2xx ou JSON inválido: `Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException`.
- Parâmetros inválidos (ex.: UF com tamanho incorreto, tipos errados, strings muito curtas): `\InvalidArgumentException`.

Sugestão: envolva as chamadas em bloco try/catch para lidar com erros previsíveis:

```php
use Zanchi\ViaCep\Service\ViaCepGetByCepService;
use Zanchi\ViaCep\Exceptions\ViaCepRequestInvalidException;

$service = new ViaCepGetByCepService();

try {
    $dto = $service->execute('01001-000');
} catch (ViaCepRequestInvalidException $e) {
    // Trate falhas de requisição/JSON
} catch (\InvalidArgumentException $e) {
    // Trate validações de entrada
}
```


## Execução de testes
Este repositório inclui testes de exemplo (pasta `tests/`). Ajuste variáveis de ambiente e conectividade conforme necessário para executar as chamadas reais ao ViaCEP.


## Licença
MIT
