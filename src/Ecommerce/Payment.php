<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Payment
 *
 * Representa os dados de pagamento de uma transação na API E-commerce Cielo.
 * Suporta: Cartão de Crédito, Débito, Boleto, PIX, QR Code, Transferência Eletrônica e e-Wallets.
 *
 * @package Cielo\API30\Ecommerce
 */
class Payment implements \JsonSerializable
{
    // Tipos de pagamento
    public const PAYMENTTYPE_CREDITCARD = 'CreditCard';
    public const PAYMENTTYPE_DEBITCARD = 'DebitCard';
    public const PAYMENTTYPE_ELECTRONIC_TRANSFER = 'ElectronicTransfer';
    public const PAYMENTTYPE_BOLETO = 'Boleto';
    public const PAYMENTTYPE_PIX = 'Pix';
    public const PAYMENTTYPE_QRCODE = 'QrCode';

    // Providers
    public const PROVIDER_BRADESCO = 'Bradesco';
    public const PROVIDER_BANCO_DO_BRASIL = 'BancoDoBrasil';
    public const PROVIDER_SIMULADO = 'Simulado';
    public const PROVIDER_CIELO = 'Cielo';
    public const PROVIDER_CIELO2 = 'Cielo2';

    // Propriedades básicas do pagamento
    private ?int $serviceTaxAmount = null;
    private int $installments = 1;
    private ?string $interest = null;
    private bool $capture = false;
    private bool $authenticate = false;
    private bool $recurrent = false;
    private ?RecurrentPayment $recurrentPayment = null;
    private ?CreditCard $creditCard = null;
    private ?DebitCard $debitCard = null;
    private ?Wallet $wallet = null;
    private ?ExternalAuthentication $externalAuthentication = null;

    // PIX
    private ?string $qrCodeBase64Image = null;
    private ?string $qrCodeString = null;

    // Dados da resposta
    private ?string $authenticationUrl = null;
    private ?string $tid = null;
    private ?string $proofOfSale = null;
    private ?string $authorizationCode = null;
    private ?string $softDescriptor = null;
    private ?string $returnUrl = null;
    private ?string $provider = null;
    private ?string $paymentId = null;
    private ?string $type = null;
    private ?int $amount = null;
    private ?string $receivedDate = null;
    private ?int $capturedAmount = null;
    private ?string $capturedDate = null;
    private ?int $voidedAmount = null;
    private ?string $voidedDate = null;
    private ?string $currency = null;
    private ?string $country = null;
    private ?string $returnCode = null;
    private ?string $returnMessage = null;
    private ?int $status = null;
    private array $links = [];
    private ?array $extraDataCollection = null;

    // Boleto
    private ?string $expirationDate = null;
    private ?string $url = null;
    private ?string $number = null;
    private ?string $boletoNumber = null;
    private ?string $barCodeNumber = null;
    private ?string $digitableLine = null;
    private ?string $address = null;
    private ?string $assignor = null;
    private ?string $demonstrative = null;
    private ?string $identification = null;
    private ?string $instructions = null;

    // Split
    private ?bool $isSplitted = null;
    private ?bool $doSplit = null;

    /**
     * Payment constructor.
     *
     * @param int $amount       Valor do pagamento em centavos
     * @param int $installments Número de parcelas
     */
    public function __construct(int $amount = 0, int $installments = 1)
    {
        $this->amount = $amount;
        $this->installments = $installments;
    }

    /**
     * Cria uma instância a partir de JSON.
     */
    public static function fromJson(string $json): static
    {
        $payment = new static();
        $payment->populate(json_decode($json));
        return $payment;
    }

    /**
     * Popula o objeto com dados da API.
     */
    public function populate(\stdClass $data): void
    {
        $this->serviceTaxAmount = isset($data->ServiceTaxAmount) ? (int) $data->ServiceTaxAmount : null;
        $this->installments     = isset($data->Installments) ? (int) $data->Installments : 1;
        $this->interest         = $data->Interest ?? null;
        $this->capture          = isset($data->Capture) ? (bool) $data->Capture : false;
        $this->authenticate     = isset($data->Authenticate) ? (bool) $data->Authenticate : false;
        $this->recurrent        = isset($data->Recurrent) ? (bool) $data->Recurrent : false;

        if (isset($data->RecurrentPayment)) {
            $this->recurrentPayment = new RecurrentPayment(false);
            $this->recurrentPayment->populate($data->RecurrentPayment);
        }

        if (isset($data->CreditCard)) {
            $this->creditCard = new CreditCard();
            $this->creditCard->populate($data->CreditCard);
        }

        if (isset($data->DebitCard)) {
            $this->debitCard = new DebitCard();
            $this->debitCard->populate($data->DebitCard);
        }

        if (isset($data->Wallet)) {
            $this->wallet = new Wallet();
            $this->wallet->populate($data->Wallet);
        }

        if (isset($data->ExternalAuthentication)) {
            $this->externalAuthentication = new ExternalAuthentication();
            $this->externalAuthentication->populate($data->ExternalAuthentication);
        }

        // PIX
        $this->qrCodeBase64Image = $data->QrCodeBase64Image ?? null;
        $this->qrCodeString      = $data->QrCodeString ?? null;

        // Boleto
        $this->expirationDate = $data->ExpirationDate ?? null;
        $this->url            = $data->Url ?? null;
        $this->boletoNumber   = $data->BoletoNumber ?? null;
        $this->barCodeNumber  = $data->BarCodeNumber ?? null;
        $this->digitableLine  = $data->DigitableLine ?? null;
        $this->address        = $data->Address ?? null;

        // Dados gerais
        $this->authenticationUrl = $data->AuthenticationUrl ?? null;
        $this->tid               = $data->Tid ?? null;
        $this->proofOfSale       = $data->ProofOfSale ?? null;
        $this->authorizationCode = $data->AuthorizationCode ?? null;
        $this->softDescriptor    = $data->SoftDescriptor ?? null;
        $this->returnUrl         = $data->ReturnUrl ?? null;
        $this->provider          = $data->Provider ?? null;
        $this->paymentId         = $data->PaymentId ?? null;
        $this->type              = $data->Type ?? null;
        $this->amount            = isset($data->Amount) ? (int) $data->Amount : null;
        $this->receivedDate      = $data->ReceivedDate ?? null;
        $this->capturedAmount    = isset($data->CapturedAmount) ? (int) $data->CapturedAmount : null;
        $this->capturedDate      = $data->CapturedDate ?? null;
        $this->voidedAmount      = isset($data->VoidedAmount) ? (int) $data->VoidedAmount : null;
        $this->voidedDate        = $data->VoidedDate ?? null;
        $this->currency          = $data->Currency ?? null;
        $this->country           = $data->Country ?? null;
        $this->returnCode        = $data->ReturnCode ?? null;
        $this->returnMessage     = $data->ReturnMessage ?? null;
        $this->status            = isset($data->Status) ? (int) $data->Status : null;
        $this->links             = isset($data->Links) ? (array) $data->Links : [];
        $this->assignor          = $data->Assignor ?? null;
        $this->demonstrative     = $data->Demonstrative ?? null;
        $this->identification    = $data->Identification ?? null;
        $this->instructions      = $data->Instructions ?? null;
        $this->isSplitted        = isset($data->IsSplitted) ? (bool) $data->IsSplitted : null;
        $this->doSplit           = isset($data->DoSplit) ? (bool) $data->DoSplit : null;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null && $v !== [] && $v !== false);
    }

    /**
     * Cria uma instância de CreditCard e a associa ao pagamento.
     *
     * @param string $securityCode CVV do cartão
     * @param string $brand       Bandeira (use as constantes de CreditCard)
     */
    public function creditCard(string $securityCode, string $brand): CreditCard
    {
        $card = new CreditCard();
        $card->setSecurityCode($securityCode);
        $card->setBrand($brand);

        $this->setType(self::PAYMENTTYPE_CREDITCARD);
        $this->setCreditCard($card);

        return $card;
    }

    /**
     * Cria uma instância de DebitCard e a associa ao pagamento.
     *
     * @param string $securityCode CVV do cartão
     * @param string $brand       Bandeira (use as constantes de DebitCard)
     */
    public function debitCard(string $securityCode, string $brand): DebitCard
    {
        $card = new DebitCard();
        $card->setSecurityCode($securityCode);
        $card->setBrand($brand);

        $this->setType(self::PAYMENTTYPE_DEBITCARD);
        $this->setDebitCard($card);

        return $card;
    }

    /**
     * Cria e configura um pagamento recorrente.
     *
     * @param bool $authorizeNow Autorizar a primeira cobrança imediatamente
     */
    public function recurrentPayment(bool $authorizeNow = true): RecurrentPayment
    {
        $recurrentPayment = new RecurrentPayment($authorizeNow);
        $this->setRecurrentPayment($recurrentPayment);
        return $recurrentPayment;
    }

    /**
     * Cria e configura uma carteira digital (e-wallet).
     *
     * @param string $type Tipo da carteira (use constantes de Wallet)
     */
    public function wallet(string $type): Wallet
    {
        $wallet = new Wallet();
        $wallet->setType($type);
        $this->setWallet($wallet);
        return $wallet;
    }

    // ===== Getters e Setters =====

    public function getServiceTaxAmount(): ?int
    {
        return $this->serviceTaxAmount;
    }

    public function setServiceTaxAmount(?int $serviceTaxAmount): static
    {
        $this->serviceTaxAmount = $serviceTaxAmount;
        return $this;
    }

    public function getInstallments(): int
    {
        return $this->installments;
    }

    public function setInstallments(int $installments): static
    {
        $this->installments = $installments;
        return $this;
    }

    public function getInterest(): ?string
    {
        return $this->interest;
    }

    public function setInterest(?string $interest): static
    {
        $this->interest = $interest;
        return $this;
    }

    public function getCapture(): bool
    {
        return $this->capture;
    }

    public function setCapture(bool $capture): static
    {
        $this->capture = $capture;
        return $this;
    }

    public function getAuthenticate(): bool
    {
        return $this->authenticate;
    }

    public function setAuthenticate(bool $authenticate): static
    {
        $this->authenticate = $authenticate;
        return $this;
    }

    public function getRecurrent(): bool
    {
        return $this->recurrent;
    }

    public function setRecurrent(bool $recurrent): static
    {
        $this->recurrent = $recurrent;
        return $this;
    }

    public function getRecurrentPayment(): ?RecurrentPayment
    {
        return $this->recurrentPayment;
    }

    public function setRecurrentPayment(?RecurrentPayment $recurrentPayment): static
    {
        $this->recurrentPayment = $recurrentPayment;
        return $this;
    }

    public function getCreditCard(): ?CreditCard
    {
        return $this->creditCard;
    }

    public function setCreditCard(?CreditCard $creditCard): static
    {
        $this->creditCard = $creditCard;
        return $this;
    }

    public function getDebitCard(): ?DebitCard
    {
        return $this->debitCard;
    }

    public function setDebitCard(?DebitCard $debitCard): static
    {
        $this->debitCard = $debitCard;
        return $this;
    }

    public function getWallet(): ?Wallet
    {
        return $this->wallet;
    }

    public function setWallet(?Wallet $wallet): static
    {
        $this->wallet = $wallet;
        return $this;
    }

    public function getExternalAuthentication(): ?ExternalAuthentication
    {
        return $this->externalAuthentication;
    }

    public function setExternalAuthentication(?ExternalAuthentication $externalAuthentication): static
    {
        $this->externalAuthentication = $externalAuthentication;
        return $this;
    }

    public function getQrCodeBase64Image(): ?string
    {
        return $this->qrCodeBase64Image;
    }

    public function setQrCodeBase64Image(?string $qrCodeBase64Image): static
    {
        $this->qrCodeBase64Image = $qrCodeBase64Image;
        return $this;
    }

    public function getQrCodeString(): ?string
    {
        return $this->qrCodeString;
    }

    public function setQrCodeString(?string $qrCodeString): static
    {
        $this->qrCodeString = $qrCodeString;
        return $this;
    }

    public function getAuthenticationUrl(): ?string
    {
        return $this->authenticationUrl;
    }

    public function setAuthenticationUrl(?string $authenticationUrl): static
    {
        $this->authenticationUrl = $authenticationUrl;
        return $this;
    }

    public function getTid(): ?string
    {
        return $this->tid;
    }

    public function setTid(?string $tid): static
    {
        $this->tid = $tid;
        return $this;
    }

    public function getProofOfSale(): ?string
    {
        return $this->proofOfSale;
    }

    public function setProofOfSale(?string $proofOfSale): static
    {
        $this->proofOfSale = $proofOfSale;
        return $this;
    }

    public function getAuthorizationCode(): ?string
    {
        return $this->authorizationCode;
    }

    public function setAuthorizationCode(?string $authorizationCode): static
    {
        $this->authorizationCode = $authorizationCode;
        return $this;
    }

    public function getSoftDescriptor(): ?string
    {
        return $this->softDescriptor;
    }

    public function setSoftDescriptor(?string $softDescriptor): static
    {
        $this->softDescriptor = $softDescriptor;
        return $this;
    }

    public function getReturnUrl(): ?string
    {
        return $this->returnUrl;
    }

    public function setReturnUrl(?string $returnUrl): static
    {
        $this->returnUrl = $returnUrl;
        return $this;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function setProvider(?string $provider): static
    {
        $this->provider = $provider;
        return $this;
    }

    public function getPaymentId(): ?string
    {
        return $this->paymentId;
    }

    public function setPaymentId(?string $paymentId): static
    {
        $this->paymentId = $paymentId;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(?int $amount): static
    {
        $this->amount = $amount;
        return $this;
    }

    public function getReceivedDate(): ?string
    {
        return $this->receivedDate;
    }

    public function setReceivedDate(?string $receivedDate): static
    {
        $this->receivedDate = $receivedDate;
        return $this;
    }

    public function getCapturedAmount(): ?int
    {
        return $this->capturedAmount;
    }

    public function setCapturedAmount(?int $capturedAmount): static
    {
        $this->capturedAmount = $capturedAmount;
        return $this;
    }

    public function getCapturedDate(): ?string
    {
        return $this->capturedDate;
    }

    public function setCapturedDate(?string $capturedDate): static
    {
        $this->capturedDate = $capturedDate;
        return $this;
    }

    public function getVoidedAmount(): ?int
    {
        return $this->voidedAmount;
    }

    public function setVoidedAmount(?int $voidedAmount): static
    {
        $this->voidedAmount = $voidedAmount;
        return $this;
    }

    public function getVoidedDate(): ?string
    {
        return $this->voidedDate;
    }

    public function setVoidedDate(?string $voidedDate): static
    {
        $this->voidedDate = $voidedDate;
        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;
        return $this;
    }

    public function getReturnCode(): ?string
    {
        return $this->returnCode;
    }

    public function setReturnCode(?string $returnCode): static
    {
        $this->returnCode = $returnCode;
        return $this;
    }

    public function getReturnMessage(): ?string
    {
        return $this->returnMessage;
    }

    public function setReturnMessage(?string $returnMessage): static
    {
        $this->returnMessage = $returnMessage;
        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getLinks(): array
    {
        return $this->links;
    }

    public function setLinks(array $links): static
    {
        $this->links = $links;
        return $this;
    }

    public function getExtraDataCollection(): ?array
    {
        return $this->extraDataCollection;
    }

    public function setExtraDataCollection(?array $extraDataCollection): static
    {
        $this->extraDataCollection = $extraDataCollection;
        return $this;
    }

    public function getExpirationDate(): ?string
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(?string $expirationDate): static
    {
        $this->expirationDate = $expirationDate;
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;
        return $this;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): static
    {
        $this->number = $number;
        return $this;
    }

    public function getBoletoNumber(): ?string
    {
        return $this->boletoNumber;
    }

    public function setBoletoNumber(?string $boletoNumber): static
    {
        $this->boletoNumber = $boletoNumber;
        return $this;
    }

    public function getBarCodeNumber(): ?string
    {
        return $this->barCodeNumber;
    }

    public function setBarCodeNumber(?string $barCodeNumber): static
    {
        $this->barCodeNumber = $barCodeNumber;
        return $this;
    }

    public function getDigitableLine(): ?string
    {
        return $this->digitableLine;
    }

    public function setDigitableLine(?string $digitableLine): static
    {
        $this->digitableLine = $digitableLine;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getAssignor(): ?string
    {
        return $this->assignor;
    }

    public function setAssignor(?string $assignor): static
    {
        $this->assignor = $assignor;
        return $this;
    }

    public function getDemonstrative(): ?string
    {
        return $this->demonstrative;
    }

    public function setDemonstrative(?string $demonstrative): static
    {
        $this->demonstrative = $demonstrative;
        return $this;
    }

    public function getIdentification(): ?string
    {
        return $this->identification;
    }

    public function setIdentification(?string $identification): static
    {
        $this->identification = $identification;
        return $this;
    }

    public function getInstructions(): ?string
    {
        return $this->instructions;
    }

    public function setInstructions(?string $instructions): static
    {
        $this->instructions = $instructions;
        return $this;
    }

    public function getIsSplitted(): ?bool
    {
        return $this->isSplitted;
    }

    public function setIsSplitted(?bool $isSplitted): static
    {
        $this->isSplitted = $isSplitted;
        return $this;
    }

    public function getDoSplit(): ?bool
    {
        return $this->doSplit;
    }

    public function setDoSplit(?bool $doSplit): static
    {
        $this->doSplit = $doSplit;
        return $this;
    }
}
