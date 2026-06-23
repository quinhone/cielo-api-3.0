<?php

namespace Cielo\API30\Laravel\Facades;

use Cielo\API30\Ecommerce\CieloEcommerce;
use Cielo\API30\Ecommerce\CreditCard;
use Cielo\API30\Ecommerce\Payment;
use Cielo\API30\Ecommerce\RecurrentPayment;
use Cielo\API30\Ecommerce\Sale;
use Illuminate\Support\Facades\Facade;

/**
 * Class Cielo
 *
 * Facade Laravel para acesso ao CieloEcommerce.
 *
 * @method static Sale createSale(Sale $sale)
 * @method static Sale getSale(string $paymentId)
 * @method static RecurrentPayment getRecurrentPayment(string $recurrentPaymentId)
 * @method static Payment cancelSale(string $paymentId, ?int $amount = null)
 * @method static Payment captureSale(string $paymentId, ?int $amount = null, ?int $serviceTaxAmount = null)
 * @method static CreditCard tokenizeCard(CreditCard $card)
 * @method static mixed zeroAuth(CreditCard $card)
 * @method static mixed queryBin(string $bin)
 *
 * @see CieloEcommerce
 *
 * @package Cielo\API30\Laravel\Facades
 */
class Cielo extends Facade
{
    /**
     * @inheritdoc
     */
    protected static function getFacadeAccessor(): string
    {
        return 'cielo';
    }
}
