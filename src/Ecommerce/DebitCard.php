<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class DebitCard
 *
 * Representa os dados de um cartão de débito para transações na API Cielo.
 * Separado de CreditCard para refletir corretamente a API.
 *
 * @package Cielo\API30\Ecommerce
 */
class DebitCard implements \JsonSerializable, CieloSerializable
{
    // Bandeiras suportadas para débito
    public const VISA = 'Visa';
    public const MASTERCARD = 'Master';
    public const ELO = 'Elo';

    private ?string $cardNumber = null;
    private ?string $holder = null;
    private ?string $expirationDate = null;
    private ?string $securityCode = null;
    private bool $saveCard = false;
    private ?string $brand = null;
    private ?string $cardToken = null;
    private ?string $cardOnFile = null;
    private ?ExternalAuthentication $externalAuthentication = null;
    private mixed $links = null;

    /**
     * Cria uma instância de DebitCard a partir de JSON.
     */
    public static function fromJson(string $json): static
    {
        $object = json_decode($json);
        $card = new static();
        $card->populate($object);
        return $card;
    }

    /**
     * @inheritdoc
     */
    public function populate(\stdClass $data): void
    {
        $this->cardNumber     = $data->CardNumber ?? null;
        $this->holder         = $data->Holder ?? null;
        $this->expirationDate = $data->ExpirationDate ?? null;
        $this->securityCode   = $data->SecurityCode ?? null;
        $this->saveCard       = isset($data->SaveCard) ? (bool) $data->SaveCard : false;
        $this->brand          = $data->Brand ?? null;
        $this->cardToken      = $data->CardToken ?? null;
        $this->cardOnFile     = $data->CardOnFile ?? null;
        $this->links          = $data->Links ?? null;

        if (isset($data->ExternalAuthentication)) {
            $this->externalAuthentication = new ExternalAuthentication();
            $this->externalAuthentication->populate($data->ExternalAuthentication);
        }
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null && $v !== false);
    }

    public function getCardNumber(): ?string
    {
        return $this->cardNumber;
    }

    public function setCardNumber(?string $cardNumber): static
    {
        $this->cardNumber = $cardNumber;
        return $this;
    }

    public function getHolder(): ?string
    {
        return $this->holder;
    }

    public function setHolder(?string $holder): static
    {
        $this->holder = $holder;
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

    public function getSecurityCode(): ?string
    {
        return $this->securityCode;
    }

    public function setSecurityCode(?string $securityCode): static
    {
        $this->securityCode = $securityCode;
        return $this;
    }

    public function getSaveCard(): bool
    {
        return $this->saveCard;
    }

    public function setSaveCard(bool $saveCard): static
    {
        $this->saveCard = $saveCard;
        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(?string $brand): static
    {
        $this->brand = $brand;
        return $this;
    }

    public function getCardToken(): ?string
    {
        return $this->cardToken;
    }

    public function setCardToken(?string $cardToken): static
    {
        $this->cardToken = $cardToken;
        return $this;
    }

    public function getCardOnFile(): ?string
    {
        return $this->cardOnFile;
    }

    public function setCardOnFile(?string $cardOnFile): static
    {
        $this->cardOnFile = $cardOnFile;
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

    public function getLinks(): mixed
    {
        return $this->links;
    }

    public function setLinks(mixed $links): static
    {
        $this->links = $links;
        return $this;
    }
}
