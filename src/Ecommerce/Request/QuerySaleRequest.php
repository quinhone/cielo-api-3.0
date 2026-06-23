<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\Sale;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class QuerySaleRequest
 *
 * Consulta uma transação (venda) na API Cielo por PaymentId.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class QuerySaleRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * QuerySaleRequest constructor.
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
     * Consulta uma venda por PaymentId.
     *
     * @param mixed $param PaymentId da transação
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiQueryURL() . '1/sales/' . $param;
        return $this->sendRequest('GET', $url);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): Sale
    {
        return Sale::fromJson($json);
    }
}
