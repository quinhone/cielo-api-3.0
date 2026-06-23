<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class RecurrentPayment
 *
 * Representa os dados de pagamento recorrente (assinaturas) na API Cielo.
 *
 * @package Cielo\API30\Ecommerce
 */
class RecurrentPayment implements \JsonSerializable
{
    // Intervalos de recorrência
    public const INTERVAL_MONTHLY = 'Monthly';
    public const INTERVAL_BIMONTHLY = 'Bimonthly';
    public const INTERVAL_QUARTERLY = 'Quarterly';
    public const INTERVAL_SEMIANNUAL = 'SemiAnnual';
    public const INTERVAL_ANNUAL = 'Annual';

    private bool $authorizeNow;
    private ?string $recurrentPaymentId = null;
    private ?string $nextRecurrency = null;
    private ?string $startDate = null;
    private ?string $endDate = null;
    private ?string $interval = null;
    private ?int $amount = null;
    private ?string $country = null;
    private ?string $createDate = null;
    private ?string $currency = null;
    private ?int $currentRecurrencyTry = null;
    private ?string $provider = null;
    private ?int $recurrencyDay = null;
    private ?int $successfulRecurrences = null;
    private array $links = [];
    private array $recurrentTransactions = [];
    private ?int $reasonCode = null;
    private ?string $reasonMessage = null;
    private ?int $status = null;

    /**
     * RecurrentPayment constructor.
     *
     * @param bool $authorizeNow Se deve autorizar a primeira cobrança imediatamente
     */
    public function __construct(bool $authorizeNow = true)
    {
        $this->authorizeNow = $authorizeNow;
    }

    /**
     * Cria uma instância a partir de JSON.
     */
    public static function fromJson(string $json): static
    {
        $object = json_decode($json);
        $recurrentPayment = new static();

        if (isset($object->RecurrentPayment)) {
            $recurrentPayment->populate($object->RecurrentPayment);
        }

        return $recurrentPayment;
    }

    /**
     * Popula o objeto com dados da API.
     */
    public function populate(\stdClass $data): void
    {
        $this->authorizeNow          = isset($data->AuthorizeNow) ? (bool) $data->AuthorizeNow : false;
        $this->recurrentPaymentId    = $data->RecurrentPaymentId ?? null;
        $this->nextRecurrency        = $data->NextRecurrency ?? null;
        $this->startDate             = $data->StartDate ?? null;
        $this->endDate               = $data->EndDate ?? null;
        $this->interval              = $data->Interval ?? null;
        $this->amount                = isset($data->Amount) ? (int) $data->Amount : null;
        $this->country               = $data->Country ?? null;
        $this->createDate            = $data->CreateDate ?? null;
        $this->currency              = $data->Currency ?? null;
        $this->currentRecurrencyTry  = isset($data->CurrentRecurrencyTry) ? (int) $data->CurrentRecurrencyTry : null;
        $this->provider              = $data->Provider ?? null;
        $this->recurrencyDay         = isset($data->RecurrencyDay) ? (int) $data->RecurrencyDay : null;
        $this->successfulRecurrences = isset($data->SuccessfulRecurrences) ? (int) $data->SuccessfulRecurrences : null;
        $this->links                 = isset($data->Links) ? (array) $data->Links : [];
        $this->recurrentTransactions = isset($data->RecurrentTransactions) ? (array) $data->RecurrentTransactions : [];
        $this->reasonCode            = isset($data->ReasonCode) ? (int) $data->ReasonCode : null;
        $this->reasonMessage         = $data->ReasonMessage ?? null;
        $this->status                = isset($data->Status) ? (int) $data->Status : null;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null && $v !== []);
    }

    public function getRecurrentPaymentId(): ?string
    {
        return $this->recurrentPaymentId;
    }

    public function getReasonCode(): ?int
    {
        return $this->reasonCode;
    }

    public function getReasonMessage(): ?string
    {
        return $this->reasonMessage;
    }

    public function getNextRecurrency(): ?string
    {
        return $this->nextRecurrency;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function getCreateDate(): ?string
    {
        return $this->createDate;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getCurrentRecurrencyTry(): ?int
    {
        return $this->currentRecurrencyTry;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function getRecurrencyDay(): ?int
    {
        return $this->recurrencyDay;
    }

    public function getSuccessfulRecurrences(): ?int
    {
        return $this->successfulRecurrences;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function getLinks(): array
    {
        return $this->links;
    }

    public function getRecurrentTransactions(): array
    {
        return $this->recurrentTransactions;
    }

    public function getAuthorizeNow(): bool
    {
        return $this->authorizeNow;
    }

    public function setAuthorizeNow(bool $authorizeNow): static
    {
        $this->authorizeNow = $authorizeNow;
        return $this;
    }

    public function getStartDate(): ?string
    {
        return $this->startDate;
    }

    public function setStartDate(?string $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?string
    {
        return $this->endDate;
    }

    public function setEndDate(?string $endDate): static
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getInterval(): ?string
    {
        return $this->interval;
    }

    public function setInterval(?string $interval): static
    {
        $this->interval = $interval;
        return $this;
    }
}
