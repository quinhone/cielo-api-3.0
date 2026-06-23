<?php

namespace Cielo\API30\Ecommerce\Request;

/**
 * Class CieloError
 *
 * Representa um erro retornado pela API Cielo.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class CieloError
{
    /**
     * CieloError constructor.
     *
     * @param string   $message Mensagem de erro
     * @param int|string $code  Código do erro
     */
    public function __construct(
        private string $message,
        private int|string $code,
    ) {}

    public function getCode(): int|string
    {
        return $this->code;
    }

    public function setCode(int|string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;
        return $this;
    }
}
