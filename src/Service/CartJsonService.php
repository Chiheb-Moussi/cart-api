<?php

namespace App\Service;


use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CartJsonService
{
    private const API_URL = 'https://dummyjson.com/carts';
    public function __construct(
        private readonly HttpClientInterface $httpClient
    ) {
    }

    /**
     * @return array
     * @throws ClientExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function fetchCarts(): array
    {
        try {
            $response = $this->httpClient->request('GET', self::API_URL);
            $data = $response->toArray();

            return $data['carts'] ?? [];
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to fetch carts from API: ' . $e->getMessage());
        }
    }

}
