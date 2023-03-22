<?php

declare(strict_types=1);

namespace App\Services;

use Log;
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
            $this->client->login($this->username, $this->password);
            $result = $this->client->put($this->basepath . $filename, $content, SFTP::SOURCE_STRING);
            Log::info('SFTP upload of $filename : ' . ($result ? 'success' : 'failed'));
        } catch (\Exception $e) {
            Log::error('SFTP upload failed: ' . $e->getMessage());
            $result = false;
        }

        return $result;
    }
}
