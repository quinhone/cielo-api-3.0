<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class ExternalAuthentication
 *
 * Representa os dados de autenticação externa (3DS 2.0) para transações.
 *
 * @package Cielo\API30\Ecommerce
 */
class ExternalAuthentication implements \JsonSerializable, CieloSerializable
{
    private ?string $cavv = null;
    private ?string $xid = null;
    private ?string $eci = null;
    private ?string $version = null;
    private ?string $referenceId = null;

    /**
     * @inheritdoc
     */
    public function populate(\stdClass $data): void
    {
        $this->cavv        = $data->Cavv ?? null;
        $this->xid         = $data->Xid ?? null;
        $this->eci         = $data->Eci ?? null;
        $this->version     = $data->Version ?? null;
        $this->referenceId = $data->ReferenceId ?? null;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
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

    public function getXid(): ?string
    {
        return $this->xid;
    }

    public function setXid(?string $xid): static
    {
        $this->xid = $xid;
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

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(?string $version): static
    {
        $this->version = $version;
        return $this;
    }

    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }

    public function setReferenceId(?string $referenceId): static
    {
        $this->referenceId = $referenceId;
        return $this;
    }
}
