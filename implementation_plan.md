# Atualização SDK Cielo API 3.0 — PHP 8.2 + Laravel 12

Atualizar o pacote descontinuado `f5sistemas/cielo-api-3.0-php` para torná-lo compatível com **PHP 8.2+** e **Laravel 12**, incorporando todos os novos recursos da API E-commerce Cielo conforme a documentação oficial atual.

---

## Análise do Estado Atual

O SDK atual apresenta os seguintes problemas:

| Aspecto | Estado Atual | Problema |
|---------|-------------|----------|
| PHP | `>= 5.6` | Não usa typed properties, union types, enums, `readonly` |
| Autoload | PSR-0 | Padrão obsoleto desde 2014 |
| HTTP Client | cURL direto | Sem abstração, difícil de testar |
| Laravel | Sem integração | Nenhum ServiceProvider, Facade ou config |
| psr/log | `^1.1` | Incompatível com Laravel 10+ (requer psr/log ^2 ou ^3) |
| Meios de pagamento | Crédito, Débito, Boleto, Transferência | Faltam: **PIX**, **QR Code**, **e-Wallets** |
| Funcionalidades | Básicas | Faltam: **Zero Auth**, **Consulta BIN**, **3DS 2.0** |
| `jsonSerialize()` | Retorna `array` sem tipo | PHP 8.1+ requer `mixed` no retorno |
| DebitCard | Reutiliza classe `CreditCard` | Deveria ser classe separada |

---

## User Review Required

> [!IMPORTANT]
> **Namespace do pacote**: Proponho alterar de `Cielo\API30` para `CieloEcommerce` com namespace raiz mais limpo. Isso **quebrará retrocompatibilidade**. Posso manter o namespace antigo se preferir, adicionando aliases.

> [!WARNING]
> **Breaking Changes**: A migração para PHP 8.2 e typed properties torna o pacote **incompatível com PHP < 8.2**. Isso é intencional dado o requisito.

## Open Questions

> [!IMPORTANT]
> 1. **Namespace**: Manter `Cielo\API30` (retrocompatível) ou migrar para um namespace novo como `CieloEcommerce`?
> 2. **Nome do pacote no Packagist**: Manter `f5sistemas/cielo-api-3.0-php` ou renomear para algo como `seu-vendor/cielo-ecommerce`?
> 3. **HTTP Client**: Substituir cURL nativo por **Guzzle** (padrão do Laravel) ou manter cURL? Guzzle facilita testes com mocking.

---

## Proposed Changes

### Componente 1: Configuração do Pacote (composer.json, autoload)

#### [MODIFY] [composer.json](file:///c:/laragon/www/cielo-api/composer.json)

Atualizar completamente:

```json
{
  "name": "f5sistemas/cielo-api-3.0-php",
  "description": "SDK para integração com a API E-commerce 3.0 da Cielo — Atualizado para PHP 8.2+ e Laravel 12",
  "license": "MIT",
  "type": "library",
  "keywords": ["cielo", "ecommerce", "payment", "pix", "credit-card", "laravel"],
  "autoload": {
    "psr-4": {
      "Cielo\\API30\\": "src/"
    }
  },
  "require": {
    "php": "^8.2",
    "ext-json": "*",
    "guzzlehttp/guzzle": "^7.0",
    "psr/log": "^2.0|^3.0"
  },
  "require-dev": {
    "phpunit/phpunit": "^10.0|^11.0",
    "orchestra/testbench": "^9.0|^10.0"
  },
  "suggest": {
    "monolog/monolog": "Permite logging avançado do fluxo de requisições"
  },
  "extra": {
    "laravel": {
      "providers": [
        "Cielo\\API30\\Laravel\\CieloServiceProvider"
      ],
      "aliases": {
        "Cielo": "Cielo\\API30\\Laravel\\Facades\\Cielo"
      }
    }
  }
}
```

**Mudanças-chave:**
- PSR-0 → PSR-4
- PHP 5.6 → PHP 8.2+
- ext-curl → guzzlehttp/guzzle
- psr/log 1 → 2|3
- Auto-discovery do ServiceProvider Laravel

---

### Componente 2: Reestruturação de Diretórios

A nova estrutura será:

```
src/
├── Merchant.php                    (atualizado)
├── Environment.php                 (interface — atualizado)
├── Ecommerce/
│   ├── CieloEcommerce.php         (atualizado — novos métodos)
│   ├── CieloSerializable.php      (atualizado)
│   ├── Environment.php            (atualizado)
│   ├── Sale.php                   (atualizado)
│   ├── Customer.php               (atualizado)
│   ├── Payment.php                (atualizado — novos campos PIX, QR)
│   ├── CreditCard.php             (atualizado — typed properties)
│   ├── DebitCard.php              [NEW] (classe separada)
│   ├── PixPayment.php             [NEW]
│   ├── QrCodePayment.php          [NEW]
│   ├── Address.php                (atualizado)
│   ├── RecurrentPayment.php       (atualizado)
│   ├── Wallet.php                 [NEW] (Apple Pay, Google Pay, Samsung Pay)
│   ├── ExternalAuthentication.php [NEW] (3DS 2.0)
│   └── Request/
│       ├── AbstractRequest.php    (atualizado — Guzzle)
│       ├── CieloError.php         (atualizado)
│       ├── CieloRequestException.php (atualizado)
│       ├── CreateSaleRequest.php  (atualizado)
│       ├── QuerySaleRequest.php   (atualizado)
│       ├── UpdateSaleRequest.php  (atualizado)
│       ├── TokenizeCardRequest.php (atualizado)
│       ├── QueryRecurrentPaymentRequest.php (atualizado)
│       ├── ZeroAuthRequest.php    [NEW]
│       └── QueryBinRequest.php    [NEW]
├── Laravel/
│   ├── CieloServiceProvider.php   [NEW]
│   ├── Facades/
│   │   └── Cielo.php              [NEW]
│   └── config/
│       └── cielo.php              [NEW]
```

---

### Componente 3: Modernização PHP 8.2 (Todas as Classes)

Aplicar em **todas** as classes existentes:

1. **Typed properties** com tipos explícitos (`string`, `?string`, `int`, `bool`)
2. **Constructor promotion** onde aplicável
3. **Return types** em todos os métodos
4. **`jsonSerialize(): mixed`** (compatibilidade com PHP 8.1+)
5. **`readonly`** em propriedades imutáveis (IDs retornados pela API)
6. **Union types** onde apropriado
7. **Null-safe operator** `?->` em `populate()`
8. **Remover `isset()` verboso** — usar null coalescing `??`

**Exemplo de transformação (Merchant.php):**

```php
// ANTES
class Merchant {
    private $id;
    private $key;
    public function __construct($id, $key) { ... }
}

// DEPOIS
class Merchant {
    public function __construct(
        private readonly string $id,
        private readonly string $key,
    ) {}
    
    public function getId(): string { return $this->id; }
    public function getKey(): string { return $this->key; }
}
```

---

### Componente 4: HTTP Client — cURL → Guzzle

#### [MODIFY] [AbstractRequest.php](file:///c:/laragon/www/cielo-api/src/Cielo/API30/Ecommerce/Request/AbstractRequest.php)

Substituir implementação cURL por Guzzle:

```php
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

abstract class AbstractRequest
{
    protected function sendRequest(string $method, string $url, ?\JsonSerializable $content = null): mixed
    {
        $client = new Client([
            'timeout' => 30,
            'verify' => true,
        ]);

        $options = [
            'headers' => [
                'Accept' => 'application/json',
                'User-Agent' => 'CieloEcommerce/3.0 PHP SDK',
                'MerchantId' => $this->merchant->getId(),
                'MerchantKey' => $this->merchant->getKey(),
                'RequestId' => uniqid(),
            ],
        ];

        if ($content !== null) {
            $options['json'] = $content;
        }

        $response = $client->request($method, $url, $options);
        return $this->readResponse(
            $response->getStatusCode(),
            $response->getBody()->getContents()
        );
    }
}
```

---

### Componente 5: Novos Meios de Pagamento

#### [NEW] `src/Ecommerce/PixPayment.php`

Suporte a pagamento via PIX com QR Code:

```php
class PixPayment implements \JsonSerializable, CieloSerializable
{
    private ?string $qrCodeBase64 = null;
    private ?string $qrCodeString = null;
    private ?int $expirationDate = null;  // Em segundos
    // ...getters/setters
}
```

#### [NEW] `src/Ecommerce/QrCodePayment.php`

Pagamento via QR Code Cielo:

```php
class QrCodePayment implements \JsonSerializable, CieloSerializable
{
    private ?string $qrCodeBase64 = null;
    private ?string $qrCodeString = null;
    // ...
}
```

#### [NEW] `src/Ecommerce/DebitCard.php`

Classe dedicada (atualmente reutiliza `CreditCard`):

```php
class DebitCard implements \JsonSerializable, CieloSerializable
{
    // Propriedades específicas de débito
    private ?string $authenticate = null;
    private ?ExternalAuthentication $externalAuthentication = null;
}
```

#### [NEW] `src/Ecommerce/Wallet.php`

E-wallets (Apple Pay, Google Pay, Samsung Pay):

```php
class Wallet implements \JsonSerializable, CieloSerializable
{
    public const APPLE_PAY = 'ApplePay';
    public const GOOGLE_PAY = 'GooglePay';
    public const SAMSUNG_PAY = 'SamsungPay';
    
    private ?string $type = null;
    private ?string $walletKey = null;
    private ?string $eci = null;
    private ?string $cavv = null;
    // ...
}
```

#### [NEW] `src/Ecommerce/ExternalAuthentication.php`

Suporte a 3DS 2.0:

```php
class ExternalAuthentication implements \JsonSerializable, CieloSerializable
{
    private ?string $cavv = null;
    private ?string $xid = null;
    private ?string $eci = null;
    private ?string $version = null;
    private ?string $referenceId = null;
}
```

---

### Componente 6: Novos Endpoints

#### [NEW] `src/Ecommerce/Request/ZeroAuthRequest.php`

Validação de cartão sem cobrança (valor R$ 0,00):

```php
class ZeroAuthRequest extends AbstractRequest
{
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiUrl() . '1/zeroauth/';
        return $this->sendRequest('POST', $url, $param);
    }
}
```

#### [NEW] `src/Ecommerce/Request/QueryBinRequest.php`

Consulta de BIN (primeiros 6 dígitos do cartão):

```php
class QueryBinRequest extends AbstractRequest
{
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiQueryURL() . '1/cardBin/' . $param;
        return $this->sendRequest('GET', $url);
    }
}
```

---

### Componente 7: Atualização do Façade Principal (CieloEcommerce)

#### [MODIFY] [CieloEcommerce.php](file:///c:/laragon/www/cielo-api/src/Cielo/API30/Ecommerce/CieloEcommerce.php)

Adicionar novos métodos:

```php
// Métodos existentes mantidos + novos:
public function zeroAuth(CreditCard $card): mixed { ... }
public function queryBin(string $bin): mixed { ... }
```

---

### Componente 8: Integração Laravel 12

#### [NEW] `src/Laravel/CieloServiceProvider.php`

```php
namespace Cielo\API30\Laravel;

use Illuminate\Support\ServiceProvider;

class CieloServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/cielo.php', 'cielo');
        
        $this->app->singleton('cielo', function ($app) {
            $merchant = new Merchant(
                config('cielo.merchant_id'),
                config('cielo.merchant_key'),
            );
            $env = config('cielo.environment') === 'production' 
                ? Environment::production() 
                : Environment::sandbox();
            
            return new CieloEcommerce($merchant, $env);
        });
    }
    
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/cielo.php' => config_path('cielo.php'),
        ], 'cielo-config');
    }
}
```

#### [NEW] `src/Laravel/Facades/Cielo.php`

```php
namespace Cielo\API30\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class Cielo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'cielo';
    }
}
```

#### [NEW] `src/Laravel/config/cielo.php`

```php
return [
    'merchant_id' => env('CIELO_MERCHANT_ID', ''),
    'merchant_key' => env('CIELO_MERCHANT_KEY', ''),
    'environment' => env('CIELO_ENVIRONMENT', 'sandbox'),
];
```

---

### Componente 9: Payment.php — Campos Novos

#### [MODIFY] [Payment.php](file:///c:/laragon/www/cielo-api/src/Cielo/API30/Ecommerce/Payment.php)

Adicionar suporte aos novos tipos:

| Novo Campo | Tipo | Descrição |
|-----------|------|-----------|
| `$pixPayment` | `?PixPayment` | Dados de PIX |
| `$qrCodePayment` | `?QrCodePayment` | Dados de QR Code |
| `$wallet` | `?Wallet` | Dados de carteira digital |
| `$externalAuthentication` | `?ExternalAuthentication` | 3DS 2.0 |
| `$isSplitted` | `?bool` | Split de pagamento |
| `$doSplit` | `?bool` | Habilita split |

Novas constantes:
```php
const PAYMENTTYPE_PIX = 'Pix';
const PAYMENTTYPE_QRCODE = 'QrCode';
```

---

### Componente 10: README.md

#### [MODIFY] [README.md](file:///c:/laragon/www/cielo-api/README.md)

Reescrever completamente com:
- Requisitos atualizados (PHP 8.2+, Laravel 12)
- Instalação via Composer
- Configuração Laravel (ServiceProvider, .env)
- Exemplos para todos os meios de pagamento
- Exemplos para PIX, Zero Auth, Consulta BIN
- Tabela de bandeiras atualizada

---

## Verificação

### Análise Estática
- `php -l` em todos os arquivos para validar sintaxe PHP 8.2
- Verificar autoload PSR-4 via `composer dump-autoload`

### Testes Manuais
- Verificar que o ServiceProvider Laravel carrega corretamente
- Validar JSON serialization das novas classes
- Confirmar que a Facade resolve o singleton corretamente
