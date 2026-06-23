<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\RecurrentPayment;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class QueryRecurrentPaymentRequest
 *
 * Consulta um pagamento recorrente na API Cielo.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class QueryRecurrentPaymentRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * QueryRecurrentPaymentRequest constructor.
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
     * Consulta um pagamento recorrente por RecurrentPaymentId.
     *
     * @param mixed $param RecurrentPaymentId
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiQueryURL() . '1/RecurrentPayment/' . $param;
        return $this->sendRequest('GET', $url);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): RecurrentPayment
    {
        return RecurrentPayment::fromJson($json);
    }
}
