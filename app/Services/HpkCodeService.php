<?php

declare(strict_types=1);

namespace App\Services;

use GuzzleHttp\Client;

class HpkCodeService
{
    protected Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function getHpkCodes(): array
    {
        $response = $this->client->get('/', [
            'http_errors' => false,
        ]);

        return json_decode(
            $response->getBody()->getContents(),
            true,
            flags: JSON_THROW_ON_ERROR
        )['hpk_codes'];
    }
}
