<?php

namespace Cielo\API30\Ecommerce\Request;

use Cielo\API30\Merchant;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;

/**
 * Class AbstractRequest
 *
 * Classe base para todas as requisições à API Cielo.
 * Utiliza Guzzle HTTP em vez de cURL para melhor testabilidade e compatibilidade.
 *
 * @package Cielo\API30\Ecommerce\Request
 */
abstract class AbstractRequest
{
    private Merchant $merchant;
    private ?LoggerInterface $logger;

    /**
     * AbstractRequest constructor.
     *
     * @param Merchant             $merchant Credenciais do lojista
     * @param LoggerInterface|null $logger   Logger PSR-3 opcional
     */
    public function __construct(Merchant $merchant, ?LoggerInterface $logger = null)
    {
        $this->merchant = $merchant;
        $this->logger = $logger;
    }

    /**
     * Executa a requisição com os parâmetros fornecidos.
     *
     * @param mixed $param Parâmetros da requisição
     * @return mixed Resposta da API
     */
    abstract public function execute(mixed $param): mixed;

    /**
     * Envia uma requisição HTTP à API Cielo usando Guzzle.
     *
     * @param string                 $method  Método HTTP (GET, POST, PUT, DELETE)
     * @param string                 $url     URL completa do endpoint
     * @param \JsonSerializable|null $content Corpo da requisição (será serializado em JSON)
     *
     * @return mixed Resposta deserializada
     *
     * @throws CieloRequestException Se a API retornar um erro
     * @throws \RuntimeException     Se houver erro de conexão
     */
    protected function sendRequest(string $method, string $url, ?\JsonSerializable $content = null): mixed
    {
        $headers = [
            'Accept'       => 'application/json',
            'User-Agent'   => 'CieloEcommerce/3.0 PHP SDK',
            'MerchantId'   => $this->merchant->getId(),
            'MerchantKey'  => $this->merchant->getKey(),
            'RequestId'    => uniqid(),
        ];

        $options = [
            'headers'  => $headers,
            'timeout'  => 60,
            'verify'   => true,
            'http_errors' => false,
        ];

        if ($content !== null) {
            $options['json'] = $content;
        }

        $this->logger?->debug('Requisição', [
            sprintf('%s %s', $method, $url),
            $headers,
            $content !== null
                ? json_decode(preg_replace(
                    '/"cardNumber"\s*:\s*"([^"]{6})[^"]+([^"]{4})"/i',
                    '"cardNumber":"$1******$2"',
                    json_encode($content)
                ))
                : null,
        ]);

        try {
            $client = new Client();
            $response = $client->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody()->getContents();
        } catch (GuzzleException $e) {
            $message = sprintf('HTTP Client error: %s', $e->getMessage());
            $this->logger?->error($message);
            throw new \RuntimeException($message, 0, $e);
        }

        $this->logger?->debug('Resposta', [
            sprintf('Código de status: %s', $statusCode),
            json_decode($responseBody),
        ]);

        return $this->readResponse($statusCode, $responseBody);
    }

    /**
     * Processa a resposta da API e trata erros.
     *
     * @param int    $statusCode   Código HTTP da resposta
     * @param string $responseBody Corpo da resposta em JSON
     *
     * @return mixed Objeto deserializado
     *
     * @throws CieloRequestException Em caso de erro da API
     */
    protected function readResponse(int $statusCode, string $responseBody): mixed
    {
        return match (true) {
            $statusCode >= 200 && $statusCode < 300 => $this->unserialize($responseBody),
            $statusCode === 400 => $this->handleBadRequest($responseBody),
            $statusCode === 404 => throw new CieloRequestException('Resource not found', 404),
            default => throw new CieloRequestException('Unknown status', $statusCode),
        };
    }

    /**
     * Trata erros 400 (Bad Request) da API.
     *
     * @throws CieloRequestException
     */
    private function handleBadRequest(string $responseBody): never
    {
        $exception = null;
        $response = json_decode($responseBody);

        if (is_array($response)) {
            foreach ($response as $error) {
                $cieloError = new CieloError(
                    $error->Message ?? 'Unknown error',
                    $error->Code ?? 0,
                );
                $exception = new CieloRequestException('Request Error', 400, $exception);
                $exception->setCieloError($cieloError);
            }
        } else {
            $cieloError = new CieloError(
                $response->Message ?? 'Unknown error',
                $response->Code ?? 0,
            );
            $exception = new CieloRequestException('Request Error', 400);
            $exception->setCieloError($cieloError);
        }

        throw $exception;
    }

    /**
     * Deserializa a resposta JSON no objeto apropriado.
     *
     * @param string $json Resposta JSON da API
     * @return mixed Objeto deserializado
     */
    abstract protected function unserialize(string $json): mixed;
}
