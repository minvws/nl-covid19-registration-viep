<?php

declare(strict_types=1);

namespace App\Services;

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
        return $this->client != null;
    }

    public function uploadFile(string $filename, string $content): bool
    {
        if (!$this->client) {
            return true;
        }

        $this->client->login($this->username, $this->password);

        return $this->client->put($this->basepath . $filename, $content, SFTP::SOURCE_STRING);
    }
}
