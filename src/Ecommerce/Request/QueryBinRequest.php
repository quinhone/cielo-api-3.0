<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class QueryBinRequest
 *
 * Consulta informações de BIN (primeiros 6-8 dígitos do cartão) na API Cielo.
 * Retorna: bandeira, tipo de cartão, banco emissor, se é internacional, etc.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class QueryBinRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * QueryBinRequest constructor.
     *
     * @param Merchant             $merchant    Credenciais do lojista
     * @param Environment          $environment Ambiente (sandbox/produção)
     * @param LoggerInterface|null $logger      Logger PSR-3 opcional
     */
    public function __construct(Merchant $merchant, Environment $environment, ?LoggerInterface $logger = null)
    {
        parent::__construct($merchant, $logger);
        $this->environment = $environment;
    }

    /**
     * Consulta informações do BIN.
     *
     * @param mixed $param Primeiros 6-8 dígitos do cartão (BIN)
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiQueryURL() . '1/cardBin/' . $param;
        return $this->sendRequest('GET', $url);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): mixed
    {
        return json_decode($json);
    }
}
