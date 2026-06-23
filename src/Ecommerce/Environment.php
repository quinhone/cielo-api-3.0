<?php

namespace Cielo\API30\Ecommerce;

/**
 * Class Environment
 *
 * Implementação dos ambientes Sandbox e Produção da API E-commerce Cielo.
 *
 * @package Cielo\API30\Ecommerce
 */
class Environment implements \Cielo\API30\Environment
{
    /**
     * Environment constructor.
     *
     * @param string $api      URL da API transacional
     * @param string $apiQuery URL da API de consulta
     */
    private function __construct(
        private readonly string $api,
        private readonly string $apiQuery,
    ) {}

    /**
     * Cria o ambiente de Sandbox (testes/homologação).
     *
     * @return self
     */
    public static function sandbox(): self
    {
        return new self(
            'https://apisandbox.cieloecommerce.cielo.com.br/',
            'https://apiquerysandbox.cieloecommerce.cielo.com.br/',
        );
    }

    /**
     * Cria o ambiente de Produção.
     *
     * @return self
     */
    public static function production(): self
    {
        return new self(
            'https://api.cieloecommerce.cielo.com.br/',
            'https://apiquery.cieloecommerce.cielo.com.br/',
        );
    }

    /**
     * Retorna a URL da API transacional.
     */
    public function getApiUrl(): string
    {
        return $this->api;
    }

    /**
     * Retorna a URL da API de consulta.
     */
    public function getApiQueryURL(): string
    {
        return $this->apiQuery;
    }
}
