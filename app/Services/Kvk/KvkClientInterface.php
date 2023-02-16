<?php

declare(strict_types=1);

namespace App\Services\Kvk;

interface KvkClientInterface
{
    public function getProfile(string $kvkNumber, bool $includeBranches = false): ?array;
}
