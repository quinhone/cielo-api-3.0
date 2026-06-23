# API-3.0-PHP — SDK Cielo E-commerce

SDK atualizado para integração com a **API E-commerce 3.0 da Cielo**.

> **Fork modernizado** do pacote descontinuado `developercielo/api-3.0-php`.
> Compatível com **PHP 8.2+** e **Laravel 12**.

## Principais recursos

- [x] Pagamentos por cartão de crédito
- [x] Pagamentos por cartão de débito
- [x] Pagamentos recorrentes (assinaturas)
- [x] Pagamentos por boleto
- [x] **Pagamentos via PIX** 🆕
- [x] **Pagamentos via QR Code** 🆕
- [x] **Carteiras digitais (Apple Pay, Google Pay, Samsung Pay)** 🆕
- [x] **Zero Auth (validação de cartão)** 🆕
- [x] **Consulta BIN** 🆕
- [x] **Autenticação 3DS 2.0** 🆕
- [x] Tokenização de cartão
- [x] Captura de autorização
- [x] Cancelamento/Estorno
- [x] Consulta de pagamentos
- [x] **Integração Laravel 12 (ServiceProvider + Facade)** 🆕

## Requisitos

- PHP **8.2** ou superior
- Extensão `ext-json`
- Composer

## Instalação

```bash
composer require f5sistemas/cielo-api-3.0-php
```

### Laravel (auto-discovery)

O ServiceProvider e a Facade são registrados automaticamente via package auto-discovery.

Publique o arquivo de configuração:

```bash
php artisan vendor:publish --tag=cielo-config
```

Configure no `.env`:

```env
CIELO_MERCHANT_ID=seu-merchant-id
CIELO_MERCHANT_KEY=sua-merchant-key
CIELO_ENVIRONMENT=sandbox
```

## Produtos e Bandeiras suportadas

```php
use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Ecommerce\DebitCard;
```

| Bandeira         | Constante              | Crédito à vista | Crédito parcelado | Débito | Voucher |
|------------------|------------------------|-----------------|-------------------|--------|---------|
| Visa             | CreditCard::VISA       | ✅              | ✅                | ✅     | ❌      |
| Master Card      | CreditCard::MASTERCARD | ✅              | ✅                | ✅     | ❌      |
| American Express | CreditCard::AMEX       | ✅              | ✅                | ❌     | ❌      |
| Elo              | CreditCard::ELO        | ✅              | ✅                | ✅     | ❌      |
| Diners Club      | CreditCard::DINERS     | ✅              | ✅                | ❌     | ❌      |
| Discover         | CreditCard::DISCOVER   | ✅              | ❌                | ❌     | ❌      |
| JCB              | CreditCard::JCB        | ✅              | ✅                | ❌     | ❌      |
| Hipercard        | CreditCard::HIPERCARD  | ✅              | ✅                | ❌     | ❌      |

## Exemplos de uso

### Uso standalone (sem Laravel)

```php
<?php
require 'vendor/autoload.php';

use Cielo\API30\Merchant;
use Cielo\API30\Ecommerce\Environment;
use Cielo\API30\Ecommerce\Sale;
use Cielo\API30\Ecommerce\CieloEcommerce;
use Cielo\API30\Ecommerce\Payment;
use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Ecommerce\Request\CieloRequestException;

$environment = Environment::sandbox();
$merchant = new Merchant('MERCHANT_ID', 'MERCHANT_KEY');
```

### Uso com Laravel

```php
use Cielo\API30\Laravel\Facades\Cielo;
use Cielo\API30\Ecommerce\Sale;
use Cielo\API30\Ecommerce\Payment;
use Cielo\API30\Ecommerce\CreditCard;

// O Facade já possui as credenciais configuradas via .env
```

---

### Pagamento com Cartão de Crédito

```php
$sale = new Sale('PEDIDO-123');

$customer = $sale->customer('Fulano de Tal');

$payment = $sale->payment(15700); // R$ 157,00

$payment->setType(Payment::PAYMENTTYPE_CREDITCARD)
        ->creditCard('123', CreditCard::VISA)
        ->setExpirationDate('12/2028')
        ->setCardNumber('4532117080573700')
        ->setHolder('Fulano de Tal');

try {
    // Standalone
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    
    // Ou via Laravel Facade
    // $sale = Cielo::createSale($sale);

    $paymentId = $sale->getPayment()->getPaymentId();
    echo "PaymentId: {$paymentId}\n";
    
    // Capturar
    $payment = (new CieloEcommerce($merchant, $environment))->captureSale($paymentId, 15700);
    
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
    echo "Erro [{$error->getCode()}]: {$error->getMessage()}\n";
}
```

### Pagamento com Cartão de Débito

```php
$sale = new Sale('PEDIDO-456');
$sale->customer('Fulano de Tal');

$payment = $sale->payment(15700);
$payment->setReturnUrl('https://suaurl.com.br/retorno');

$payment->debitCard('123', CreditCard::VISA)
        ->setExpirationDate('12/2028')
        ->setCardNumber('4532117080573700')
        ->setHolder('Fulano de Tal');

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    
    $paymentId = $sale->getPayment()->getPaymentId();
    $authenticationUrl = $sale->getPayment()->getAuthenticationUrl();
    
    // Redirecionar o usuário para $authenticationUrl
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Pagamento via PIX

```php
$sale = new Sale('PEDIDO-789');

$customer = $sale->customer('Fulano de Tal');
$customer->setIdentity('12345678900');
$customer->setIdentityType('CPF');

$payment = $sale->payment(10000); // R$ 100,00
$payment->setType(Payment::PAYMENTTYPE_PIX);
$payment->setProvider(Payment::PROVIDER_CIELO2);

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    
    $qrCode = $sale->getPayment()->getQrCodeBase64Image();
    $qrCodeString = $sale->getPayment()->getQrCodeString();
    
    // Exibir QR Code para o cliente (base64 -> imagem)
    echo "<img src='data:image/png;base64,{$qrCode}' />";
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Pagamento com Boleto

```php
$sale = new Sale('PEDIDO-101');

$customer = $sale->customer('Fulano de Tal');
$customer->setIdentity('00000000001')
         ->setIdentityType('CPF');
$customer->address()
         ->setZipCode('22750012')
         ->setCountry('BRA')
         ->setState('RJ')
         ->setCity('Rio de Janeiro')
         ->setDistrict('Centro')
         ->setStreet('Av Marechal Camara')
         ->setNumber('123');

$payment = $sale->payment(15700);
$payment->setType(Payment::PAYMENTTYPE_BOLETO)
        ->setAddress('Rua de Teste')
        ->setBoletoNumber('1234')
        ->setAssignor('Empresa de Teste')
        ->setDemonstrative('Demonstrativo Teste')
        ->setExpirationDate(date('d/m/Y', strtotime('+1 month')))
        ->setIdentification('11884926754')
        ->setInstructions('Esse é um boleto de exemplo');

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    
    $boletoURL = $sale->getPayment()->getUrl();
    echo "URL Boleto: {$boletoURL}\n";
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Tokenização de Cartão

```php
$card = new CreditCard();
$card->setCustomerName('Fulano de Tal');
$card->setCardNumber('4532117080573700');
$card->setHolder('Fulano de Tal');
$card->setExpirationDate('12/2028');
$card->setBrand(CreditCard::VISA);

try {
    $card = (new CieloEcommerce($merchant, $environment))->tokenizeCard($card);
    $token = $card->getCardToken();
    echo "Token: {$token}\n";
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Pagamento com Cartão Tokenizado

```php
$sale = new Sale('PEDIDO-202');
$sale->customer('Fulano de Tal');

$payment = $sale->payment(15700);
$payment->setType(Payment::PAYMENTTYPE_CREDITCARD)
        ->creditCard('123', CreditCard::VISA)
        ->setCardToken('TOKEN-ARMAZENADO');

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    $paymentId = $sale->getPayment()->getPaymentId();
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Pagamento Recorrente

```php
use Cielo\API30\Ecommerce\RecurrentPayment;

$sale = new Sale('PEDIDO-303');
$sale->customer('Fulano de Tal');

$payment = $sale->payment(29900); // R$ 299,00

$payment->setType(Payment::PAYMENTTYPE_CREDITCARD)
        ->creditCard('123', CreditCard::VISA)
        ->setExpirationDate('12/2028')
        ->setCardNumber('4532117080573700')
        ->setHolder('Fulano de Tal');

$payment->recurrentPayment(true)
        ->setInterval(RecurrentPayment::INTERVAL_MONTHLY);

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    $recurrentId = $sale->getPayment()->getRecurrentPayment()->getRecurrentPaymentId();
    echo "RecurrentPaymentId: {$recurrentId}\n";
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Zero Auth (Validação de Cartão)

```php
$card = new CreditCard();
$card->setCardNumber('4532117080573700');
$card->setHolder('Fulano de Tal');
$card->setExpirationDate('12/2028');
$card->setSecurityCode('123');
$card->setBrand(CreditCard::VISA);

try {
    $result = (new CieloEcommerce($merchant, $environment))->zeroAuth($card);
    
    if ($result->Valid) {
        echo "Cartão válido!\n";
    } else {
        echo "Cartão inválido: {$result->ReturnMessage}\n";
    }
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Consulta BIN

```php
try {
    $result = (new CieloEcommerce($merchant, $environment))->queryBin('453211');
    
    echo "Bandeira: {$result->Provider}\n";
    echo "Tipo: {$result->CardType}\n";
    echo "Internacional: " . ($result->ForeignCard ? 'Sim' : 'Não') . "\n";
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

### Carteira Digital (e-Wallet)

```php
use Cielo\API30\Ecommerce\Wallet;

$sale = new Sale('PEDIDO-404');
$sale->customer('Fulano de Tal');

$payment = $sale->payment(15700);
$payment->setType(Payment::PAYMENTTYPE_CREDITCARD);

$wallet = $payment->wallet(Wallet::GOOGLE_PAY);
$wallet->setWalletKey('CHAVE-DO-GOOGLE-PAY');
$wallet->setCavv('CAVV-VALUE');
$wallet->setEci('05');

try {
    $sale = (new CieloEcommerce($merchant, $environment))->createSale($sale);
    $paymentId = $sale->getPayment()->getPaymentId();
} catch (CieloRequestException $e) {
    $error = $e->getCieloError();
}
```

## Uso com Laravel Facade

Todos os exemplos acima funcionam com o Facade `Cielo::`:

```php
use Cielo\API30\Laravel\Facades\Cielo;

// Criar venda
$sale = Cielo::createSale($sale);

// Consultar
$sale = Cielo::getSale($paymentId);

// Capturar
$payment = Cielo::captureSale($paymentId, 15700);

// Cancelar
$payment = Cielo::cancelSale($paymentId, 15700);

// Tokenizar
$card = Cielo::tokenizeCard($card);

// Zero Auth
$result = Cielo::zeroAuth($card);

// Consulta BIN
$result = Cielo::queryBin('453211');
```

## Ambientes

| Ambiente   | URL Transacional                                   | URL Consulta                                         |
|------------|---------------------------------------------------|------------------------------------------------------|
| Sandbox    | `https://apisandbox.cieloecommerce.cielo.com.br/`  | `https://apiquerysandbox.cieloecommerce.cielo.com.br/` |
| Produção   | `https://api.cieloecommerce.cielo.com.br/`          | `https://apiquery.cieloecommerce.cielo.com.br/`        |

## Documentação

Para mais informações sobre a API E-commerce Cielo:
[Documentação Oficial](https://docs.cielo.com.br/ecommerce-cielo/docs/sobre-api-ecommerce)

## Licença

MIT
