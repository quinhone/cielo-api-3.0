<?php

namespace Cielo\API30\Ecommerce\Request;

/**
 * Class CieloRequestException
 *
 * Exceção lançada quando a API Cielo retorna um erro.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class CieloRequestException extends \Exception
{
    private ?CieloError $cieloError = null;

    /**
     * CieloRequestException constructor.
     *
     * @param string          $message  Mensagem da exceção
     * @param int             $code     Código HTTP do erro
     * @param \Throwable|null $previous Exceção anterior (para encadeamento)
     */
    public function __construct(string $message, int $code, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function getCieloError(): ?CieloError
    {
        return $this->cieloError;
    }

    public function setCieloError(CieloError $cieloError): static
    {
        $this->cieloError = $cieloError;
        return $this;
    }
}
