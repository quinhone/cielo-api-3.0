<?php

namespace Cielo\API30;

/**
 * Interface Environment
 *
 * Define os métodos para obter as URLs da API E-commerce Cielo.
 *
 * @package Cielo\API30
 */
interface Environment
{
    /**
     * Retorna a URL da API transacional
     *
     * @return string URL base da API
     */
    public function getApiUrl(): string;

    /**
     * Retorna a URL da API de consulta
     *
     * @return string URL base da API de consulta
     */
    public function getApiQueryURL(): string;
}
