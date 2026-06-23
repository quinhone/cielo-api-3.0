<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\Sale;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class CreateSaleRequest
 *
 * Cria uma nova transação (venda) na API Cielo.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class CreateSaleRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * CreateSaleRequest constructor.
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
     * @inheritdoc
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiUrl() . '1/sales/';
        return $this->sendRequest('POST', $url, $param);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): Sale
    {
        return Sale::fromJson($json);
    }
}
