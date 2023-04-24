<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Log;
use phpseclib3\Net\SFTP;

/**
 * Uploads data
 *
 * @package App\Services
 */
class SftpUploadService
{
    protected string $username;
    protected string $password;
    protected string $basepath;
    protected ?SFTP $client = null;

    public function __construct(?SFTP $client, string $username, string $password, string $basepath)
    {
        $this->client = $client;

        $this->username = $username;
        $this->password = $password;
        $this->basepath = $basepath;
    }

    public function isEnabled(): bool
    {
        if ($this->client || config('amp.sftp.mock')) {
            return true;
        }

        return false;
    }

    public function uploadFile(string $filename, string $content): bool
    {
        if (!$this->client || config('amp.sftp.mock')) {
            return true;
        }

        try {
            $result = $this->client->login($this->username, $this->password);
            if (!$result) {
                throw new \Exception('connection or login failed');
            }
            $result = $this->client->put($this->basepath . $filename, $content, SFTP::SOURCE_STRING);
            if (!$result) {
                throw new \Exception('PUT request failed');
            }
        } catch (\Exception $e) {
            Log::error("AMP SFTP upload of $filename failed: " . $e->getMessage());
            return false;
        }

        Log::info("AMP SFTP upload of $filename succeeded");
        return true;
    }
}
