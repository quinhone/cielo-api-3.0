<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Customer
 *
 * Representa os dados do comprador.
 *
 * @package Cielo\API30\Ecommerce
 */
class Customer implements \JsonSerializable
{
    private ?string $name = null;
    private ?string $email = null;
    private ?string $birthDate = null;
    private ?string $identity = null;
    private ?string $identityType = null;
    private ?string $phone = null;
    private ?string $mobile = null;
    private ?Address $address = null;
    private ?Address $deliveryAddress = null;

    /**
     * Customer constructor.
     *
     * @param string|null $name Nome do comprador
     */
    public function __construct(?string $name = null)
    {
        $this->name = $name;
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
    }

    /**
     * Popula o objeto com dados da API.
     */
    public function populate(\stdClass $data): void
    {
        $this->name         = $data->Name ?? null;
        $this->email        = $data->Email ?? null;
        $this->birthDate    = $data->Birthdate ?? $data->BirthDate ?? null;
        $this->identity     = $data->Identity ?? null;
        $this->identityType = $data->IdentityType ?? null;
        $this->phone        = $data->Phone ?? null;
        $this->mobile       = $data->Mobile ?? null;

        if (isset($data->Address)) {
            $this->address = new Address();
            $this->address->populate($data->Address);
        }

        if (isset($data->DeliveryAddress)) {
            $this->deliveryAddress = new Address();
            $this->deliveryAddress->populate($data->DeliveryAddress);
        }
    }

    /**
     * Cria e retorna um novo endereço de cobrança.
     */
    public function address(): Address
    {
        $address = new Address();
        $this->setAddress($address);
        return $address;
    }

    /**
     * Cria e retorna um novo endereço de entrega.
     */
    public function deliveryAddress(): Address
    {
        $address = new Address();
        $this->setDeliveryAddress($address);
        return $address;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getBirthDate(): ?string
    {
        return $this->birthDate;
    }

    public function setBirthDate(?string $birthDate): static
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getIdentity(): ?string
    {
        return $this->identity;
    }

    public function setIdentity(?string $identity): static
    {
        $this->identity = $identity;
        return $this;
    }

    public function getIdentityType(): ?string
    {
        return $this->identityType;
    }

    public function setIdentityType(?string $identityType): static
    {
        $this->identityType = $identityType;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): static
    {
        $this->mobile = $mobile;
        return $this;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getDeliveryAddress(): ?Address
    {
        return $this->deliveryAddress;
    }

    public function setDeliveryAddress(?Address $deliveryAddress): static
    {
        $this->deliveryAddress = $deliveryAddress;
        return $this;
    }
}
