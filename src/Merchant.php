<?php

namespace Cielo\API30;

/**
 * Class Merchant
 *
 * Representa as credenciais do lojista para autenticação na API Cielo.
 *
 * @package Cielo\API30
 */
class Merchant
{
    /**
     * Merchant constructor.
     *
     * @param string $id  MerchantId — Identificador da loja na Cielo
     * @param string $key MerchantKey — Chave pública para autenticação
     */
    public function __construct(
        private readonly string $id,
        private readonly string $key,
    ) {}

    /**
     * Retorna o identificador da loja (MerchantId)
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Retorna a chave de autenticação da loja (MerchantKey)
     */
    public function getKey(): string
    {
        return $this->key;
    }
}
