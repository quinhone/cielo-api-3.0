<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class QrCodePayment
 *
 * Representa os dados de pagamento via QR Code Cielo.
 *
 * @package Cielo\API30\Ecommerce
 */
class QrCodePayment implements \JsonSerializable, CieloSerializable
{
    private ?string $qrCodeBase64 = null;
    private ?string $qrCodeString = null;
    private ?string $merchantOrderId = null;

    /**
     * @inheritdoc
     */
    public function populate(\stdClass $data): void
    {
        $this->qrCodeBase64  = $data->QrCodeBase64Image ?? $data->QrCodeBase64 ?? null;
        $this->qrCodeString  = $data->QrCodeString ?? null;
        $this->merchantOrderId = $data->MerchantOrderId ?? null;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
    }

    public function getQrCodeBase64(): ?string
    {
        return $this->qrCodeBase64;
    }

    public function setQrCodeBase64(?string $qrCodeBase64): static
    {
        $this->qrCodeBase64 = $qrCodeBase64;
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

    public function getMerchantOrderId(): ?string
    {
        return $this->merchantOrderId;
    }

    public function setMerchantOrderId(?string $merchantOrderId): static
    {
        $this->merchantOrderId = $merchantOrderId;
        return $this;
    }
}
