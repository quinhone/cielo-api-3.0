<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class ZeroAuthRequest
 *
 * Realiza validação de cartão sem cobrança (Zero Auth) na API Cielo.
 * Verifica se o cartão é válido sem debitar nenhum valor.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class ZeroAuthRequest extends AbstractRequest
{
    private Environment $environment;

    /**
     * ZeroAuthRequest constructor.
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
     * Executa a validação Zero Auth.
     *
     * @param mixed $param Instância de CreditCard ou dados do cartão
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiUrl() . '1/zeroauth/';
        return $this->sendRequest('POST', $url, $param);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): mixed
    {
        return json_decode($json);
    }
}
