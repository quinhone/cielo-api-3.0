<?php

namespace Cielo\API30\Tests;

use Cielo\API30\Ecommerce\CieloEcommerce;
use Cielo\API30\Laravel\Facades\Cielo;
use Cielo\API30\Laravel\CieloServiceProvider;
use Orchestra\Testbench\TestCase;

class LaravelIntegrationTest extends TestCase
{
    /**
     * @param \Illuminate\Foundation\Application $app
     * @return array<int, string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            CieloServiceProvider::class,
        ];
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     * @return array<string, string>
     */
    protected function getPackageAliases($app): array
    {
        return [
            'Cielo' => Cielo::class,
        ];
    }

    public function test_service_provider_registers_singleton(): void
    {
        $cielo = $this->app->make('cielo');
        $this->assertInstanceOf(CieloEcommerce::class, $cielo);

        $cielo2 = $this->app->make(CieloEcommerce::class);
        $this->assertSame($cielo, $cielo2);
    }

    public function test_facade_resolves_instance(): void
    {
        $this->assertInstanceOf(CieloEcommerce::class, Cielo::getFacadeRoot());
    }

    public function test_config_is_loaded(): void
    {
        $this->assertSame('', config('cielo.merchant_id'));
        $this->assertSame('', config('cielo.merchant_key'));
        $this->assertSame('sandbox', config('cielo.environment'));
    }
}
