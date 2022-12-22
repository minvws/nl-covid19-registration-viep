<?php

declare(strict_types=1);

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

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

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not fetch HPK codes', [
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }

        $codes = json_decode(
            $response->getBody()->getContents(),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        return $codes['hpk_codes'] ?? [];
    }
}
