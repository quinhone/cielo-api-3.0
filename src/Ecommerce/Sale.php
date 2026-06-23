<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Sale
 *
 * Representa uma transação/venda completa na API Cielo.
 *
 * @package Cielo\API30\Ecommerce
 */
class Sale implements \JsonSerializable
{
    private ?string $merchantOrderId = null;
    private ?Customer $customer = null;
    private ?Payment $payment = null;

    /**
     * Sale constructor.
     *
     * @param string|null $merchantOrderId Identificador do pedido na loja
     */
    public function __construct(?string $merchantOrderId = null)
    {
        $this->merchantOrderId = $merchantOrderId;
    }

    /**
     * Cria uma instância a partir de JSON.
     */
    public static function fromJson(string $json): static
    {
        $object = json_decode($json);
        $sale = new static();
        $sale->populate($object);
        return $sale;
    }

    /**
     * Popula o objeto com dados da API.
     */
    public function populate(\stdClass $data): void
    {
        $this->merchantOrderId = $data->MerchantOrderId ?? null;

        if (isset($data->Customer)) {
            $this->customer = new Customer();
            $this->customer->populate($data->Customer);
        }

        if (isset($data->Payment)) {
            $this->payment = new Payment();
            $this->payment->populate($data->Payment);
        }
    }

    /**
     * @inheritdoc
     */
    public function jsonSerialize(): mixed
    {
        return array_filter(get_object_vars($this), fn($v) => $v !== null);
    }

    /**
     * Cria e retorna uma instância de Customer.
     *
     * @param string $name Nome do comprador
     */
    public function customer(string $name): Customer
    {
        $customer = new Customer($name);
        $this->setCustomer($customer);
        return $customer;
    }

    /**
     * Cria e retorna uma instância de Payment.
     *
     * @param int $amount       Valor em centavos
     * @param int $installments Número de parcelas
     */
    public function payment(int $amount, int $installments = 1): Payment
    {
        $payment = new Payment($amount, $installments);
        $this->setPayment($payment);
        return $payment;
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

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(Customer $customer): static
    {
        $this->customer = $customer;
        return $this;
    }

    public function getPayment(): ?Payment
    {
        return $this->payment;
    }

    public function setPayment(Payment $payment): static
    {
        $this->payment = $payment;
        return $this;
    }
}
