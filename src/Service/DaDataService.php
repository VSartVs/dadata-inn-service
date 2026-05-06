<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class DaDataService
{
    public function __construct(
        private readonly string  $daDataKey,
        private HttpClientInterface $client,
    )
    {}

    public function getOrganizationByInn(string $inn): array
    {
        $response = $this->client->request(
            'POST',
            'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party',
            [
                'headers' => [
                    'Authorization' => 'Token ' . $this->daDataKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'query' => $inn
                ],
            ]
        );
        return $response->toArray();

    }
}
