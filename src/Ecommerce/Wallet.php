<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Wallet
 *
 * Representa os dados de carteiras digitais (e-wallets):
 * Apple Pay, Google Pay, Samsung Pay.
 *
 * @package Cielo\API30\Ecommerce
 */
class Wallet implements \JsonSerializable, CieloSerializable
{
    // Tipos de carteira digital
    public const APPLE_PAY = 'ApplePay';
    public const GOOGLE_PAY = 'GooglePay';
    public const SAMSUNG_PAY = 'SamsungPay';

    private ?string $type = null;
    private ?string $walletKey = null;
    private ?string $eci = null;
    private ?string $cavv = null;
    private ?string $additionalData = null;

    /**
     * @inheritdoc
     */
    public function populate(\stdClass $data): void
    {
        $this->type           = $data->Type ?? null;
        $this->walletKey      = $data->WalletKey ?? null;
        $this->eci            = $data->Eci ?? null;
        $this->cavv           = $data->Cavv ?? null;
        $this->additionalData = $data->AdditionalData ?? null;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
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

    public function getWalletKey(): ?string
    {
        return $this->walletKey;
    }

    public function setWalletKey(?string $walletKey): static
    {
        $this->walletKey = $walletKey;
        return $this;
    }

    public function getEci(): ?string
    {
        return $this->eci;
    }

    public function setEci(?string $eci): static
    {
        $this->eci = $eci;
        return $this;
    }

    public function getCavv(): ?string
    {
        return $this->cavv;
    }

    public function setCavv(?string $cavv): static
    {
        $this->cavv = $cavv;
        return $this;
    }

    public function getAdditionalData(): ?string
    {
        return $this->additionalData;
    }

    public function setAdditionalData(?string $additionalData): static
    {
        $this->additionalData = $additionalData;
        return $this;
    }
}
