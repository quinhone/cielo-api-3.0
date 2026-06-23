<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class TokenizeCardRequest
 *
 * Tokeniza um cartão de crédito na API Cielo.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class TokenizeCardRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * TokenizeCardRequest constructor.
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
     * Tokeniza o cartão.
     *
     * @param mixed $param Instância de CreditCard a ser tokenizada
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiUrl() . '1/card/';
        return $this->sendRequest('POST', $url, $param);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): CreditCard
    {
        return CreditCard::fromJson($json);
    }
}
