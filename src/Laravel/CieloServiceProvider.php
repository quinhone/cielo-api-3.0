<?php

namespace Cielo\API30\Laravel;

use Cielo\API30\Ecommerce\CieloEcommerce;
use Cielo\API30\Ecommerce\Environment;
use Cielo\API30\Merchant;
use Illuminate\Support\ServiceProvider;

/**
 * Class CieloServiceProvider
 *
 * Service Provider para integração do SDK Cielo com Laravel.
 * Registra o singleton CieloEcommerce no container e publica a configuração.
 *
 * @package Cielo\API30\Laravel
 */
class CieloServiceProvider extends ServiceProvider
{
    /**
     * Registra os bindings no container.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/cielo.php',
            'cielo',
        );

        $this->app->singleton('cielo', function ($app) {
            $merchant = new Merchant(
                config('cielo.merchant_id', ''),
                config('cielo.merchant_key', ''),
            );

            $environment = match (config('cielo.environment', 'sandbox')) {
                'production' => Environment::production(),
                default      => Environment::sandbox(),
            };

            return new CieloEcommerce($merchant, $environment);
        });

        $this->app->alias('cielo', CieloEcommerce::class);
    }

    /**
     * Inicializa o service provider.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/cielo.php' => $this->app->configPath('cielo.php'),
        ], 'cielo-config');
    }

    /**
     * Serviços providos pelo provider.
     *
     * @return array<string>
     */
    public function provides(): array
    {
        return ['cielo', CieloEcommerce::class];
    }
}
