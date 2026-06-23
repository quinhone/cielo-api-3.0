<?php

namespace Cielo\API30\Ecommerce;

use Cielo\API30\Ecommerce\Request\CreateSaleRequest;
use Cielo\API30\Ecommerce\Request\QueryBinRequest;
use Cielo\API30\Ecommerce\Request\QueryRecurrentPaymentRequest;
use Cielo\API30\Ecommerce\Request\QuerySaleRequest;
use Cielo\API30\Ecommerce\Request\TokenizeCardRequest;
use Cielo\API30\Ecommerce\Request\UpdateSaleRequest;
use Cielo\API30\Ecommerce\Request\ZeroAuthRequest;
use Cielo\API30\Merchant;
use Psr\Log\LoggerInterface;

/**
 * Class CieloEcommerce
 *
 * Classe principal (façade) do SDK Cielo E-commerce.
 * Ponto de entrada para todas as operações com a API.
 *
 * @package Cielo\API30\Ecommerce
 */
class CieloEcommerce
{
    private Merchant $merchant;
    private Environment $environment;
    private ?LoggerInterface $logger;

    /**
     * CieloEcommerce constructor.
     *
     * @param Merchant             $merchant    Credenciais do lojista
     * @param Environment|null     $environment Ambiente: {@link Environment::production()} ou {@link Environment::sandbox()}
     * @param LoggerInterface|null $logger      Logger PSR-3 opcional para debug
     */
    public function __construct(Merchant $merchant, ?Environment $environment = null, ?LoggerInterface $logger = null)
    {
        $this->merchant    = $merchant;
        $this->environment = $environment ?? Environment::production();
        $this->logger      = $logger;
    }

    /**
     * Cria uma nova transação (venda) na Cielo.
     *
     * @param Sale $sale Transação pré-configurada
     * @return Sale Transação com dados retornados pela Cielo (PaymentId, TID, Status, etc.)
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function createSale(Sale $sale): Sale
    {
        $request = new CreateSaleRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($sale);
    }

    /**
     * Consulta uma transação por PaymentId.
     *
     * @param string $paymentId PaymentId da transação
     * @return Sale Dados completos da transação
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function getSale(string $paymentId): Sale
    {
        $request = new QuerySaleRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($paymentId);
    }

    /**
     * Consulta um pagamento recorrente.
     *
     * @param string $recurrentPaymentId RecurrentPaymentId
     * @return RecurrentPayment Dados da recorrência
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function getRecurrentPayment(string $recurrentPaymentId): RecurrentPayment
    {
        $request = new QueryRecurrentPaymentRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($recurrentPaymentId);
    }

    /**
     * Cancela (estorna) uma transação.
     *
     * @param string   $paymentId PaymentId da transação
     * @param int|null $amount    Valor a cancelar em centavos (null = cancelamento total)
     * @return Payment Dados do cancelamento
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function cancelSale(string $paymentId, ?int $amount = null): Payment
    {
        $request = new UpdateSaleRequest('void', $this->merchant, $this->environment, $this->logger);
        $request->setAmount($amount);
        return $request->execute($paymentId);
    }

    /**
     * Captura uma transação previamente autorizada.
     *
     * @param string   $paymentId        PaymentId da transação
     * @param int|null $amount           Valor a capturar em centavos (null = valor total)
     * @param int|null $serviceTaxAmount Valor da taxa de serviço em centavos
     * @return Payment Dados da captura
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function captureSale(string $paymentId, ?int $amount = null, ?int $serviceTaxAmount = null): Payment
    {
        $request = new UpdateSaleRequest('capture', $this->merchant, $this->environment, $this->logger);
        $request->setAmount($amount);
        $request->setServiceTaxAmount($serviceTaxAmount);
        return $request->execute($paymentId);
    }

    /**
     * Tokeniza um cartão de crédito.
     *
     * @param CreditCard $card Cartão a ser tokenizado
     * @return CreditCard Cartão com token gerado
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function tokenizeCard(CreditCard $card): CreditCard
    {
        $request = new TokenizeCardRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($card);
    }

    /**
     * Realiza validação Zero Auth — verifica se o cartão é válido sem debitar.
     *
     * @param CreditCard $card Cartão a ser validado
     * @return mixed Resultado da validação (Valid, ReturnCode, ReturnMessage, IssuerTransactionId)
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function zeroAuth(CreditCard $card): mixed
    {
        $request = new ZeroAuthRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($card);
    }

    /**
     * Consulta informações do BIN (primeiros 6-8 dígitos do cartão).
     *
     * Retorna: Provider, CardType, ForeignCard, CorporateCard, Issuer, IssuerCode.
     *
     * @param string $bin Primeiros 6-8 dígitos do cartão
     * @return mixed Informações do BIN
     *
     * @throws \Cielo\API30\Ecommerce\Request\CieloRequestException
     */
    public function queryBin(string $bin): mixed
    {
        $request = new QueryBinRequest($this->merchant, $this->environment, $this->logger);
        return $request->execute($bin);
    }
}
