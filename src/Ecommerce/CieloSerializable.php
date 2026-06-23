<?php

namespace Cielo\API30\Ecommerce;

/**
 * Interface CieloSerializable
 *
 * Interface para objetos que podem ser serializados em JSON e populados a partir de dados da API.
 *
 * @package Cielo\API30\Ecommerce
 */
interface CieloSerializable extends \JsonSerializable
{
    /**
     * Popula o objeto com os dados retornados pela API Cielo.
     *
     * @param \stdClass $data Dados retornados pela API
     * @return void
     */
    public function populate(\stdClass $data): void;
}
