<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Ecommerce\Payment;
use Cielo\API30\Environment;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class UpdateSaleRequest
 *
 * Atualiza uma transação: captura ou cancelamento.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
class UpdateSaleRequest extends AbstractRequest
{
    private Environment $environment;
    private string $type;
    private ?int $serviceTaxAmount = null;
    private ?int $amount = null;

    /**
     * UpdateSaleRequest constructor.
     *
     * @param string               $type        Tipo da operação ('capture' ou 'void')
     * @param Merchant             $merchant    Credenciais do lojista
     * @param Environment          $environment Ambiente (sandbox/produção)
     * @param LoggerInterface|null $logger      Logger PSR-3 opcional
     */
    public function __construct(string $type, Merchant $merchant, Environment $environment, ?LoggerInterface $logger = null)
    {
        parent::__construct($merchant, $logger);
        $this->environment = $environment;
        $this->type = $type;
    }

    /**
     * Executa a captura ou cancelamento.
     *
     * @param mixed $param PaymentId da transação
     */
    public function execute(mixed $param): mixed
    {
        $url = $this->environment->getApiUrl() . '1/sales/' . $param . '/' . $this->type;
        $params = [];

        if ($this->amount !== null) {
            $params['amount'] = $this->amount;
        }

        if ($this->serviceTaxAmount !== null) {
            $params['serviceTaxAmount'] = $this->serviceTaxAmount;
        }

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        return $this->sendRequest('PUT', $url);
    }

    /**
     * @inheritdoc
     */
    protected function unserialize(string $json): Payment
    {
        return Payment::fromJson($json);
    }

    public function getServiceTaxAmount(): ?int
    {
        return $this->serviceTaxAmount;
    }

    public function setServiceTaxAmount(?int $serviceTaxAmount): static
    {
        $this->serviceTaxAmount = $serviceTaxAmount;
        return $this;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(?int $amount): static
    {
        $this->amount = $amount;
        return $this;
    }
}
