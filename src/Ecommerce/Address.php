<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Address
 *
 * Representa o endereço do cliente (billing ou delivery).
 *
 * @package Cielo\API30\Ecommerce
 */
class Address implements CieloSerializable
{
    private ?string $street = null;
    private ?string $number = null;
    private ?string $complement = null;
    private ?string $zipCode = null;
    private ?string $city = null;
    private ?string $state = null;
    private ?string $country = null;
    private ?string $district = null;

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
    }

    /**
     * @inheritdoc
     */
    public function populate(\stdClass $data): void
    {
        $this->street     = $data->Street ?? null;
        $this->number     = $data->Number ?? null;
        $this->complement = $data->Complement ?? null;
        $this->zipCode    = $data->ZipCode ?? null;
        $this->city       = $data->City ?? null;
        $this->state      = $data->State ?? null;
        $this->country    = $data->Country ?? null;
        $this->district   = $data->District ?? null;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): static
    {
        $this->street = $street;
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

    public function getComplement(): ?string
    {
        return $this->complement;
    }

    public function setComplement(?string $complement): static
    {
        $this->complement = $complement;
        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(?string $zipCode): static
    {
        $this->zipCode = $zipCode;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;
        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): static
    {
        $this->state = $state;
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

    public function getDistrict(): ?string
    {
        return $this->district;
    }

    public function setDistrict(?string $district): static
    {
        $this->district = $district;
        return $this;
    }
}
