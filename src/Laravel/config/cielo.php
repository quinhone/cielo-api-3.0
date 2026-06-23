<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cielo Merchant ID
    |--------------------------------------------------------------------------
    |
    | Identificador da loja na plataforma Cielo.
    | Obtenha em: https://cadastrosandbox.cieloecommerce.cielo.com.br/
    |
    */
    'merchant_id' => env('CIELO_MERCHANT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Cielo Merchant Key
    |--------------------------------------------------------------------------
    |
    | Chave de autenticação da loja na plataforma Cielo.
    |
    */
    'merchant_key' => env('CIELO_MERCHANT_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Ambiente
    |--------------------------------------------------------------------------
    |
    | Define o ambiente da API: 'sandbox' para testes ou 'production' para produção.
    |
    | Valores aceitos: 'sandbox', 'production'
    |
    */
    'environment' => env('CIELO_ENVIRONMENT', 'sandbox'),

];
