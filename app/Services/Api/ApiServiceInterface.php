<?php

declare(strict_types=1);

namespace App\Services\Api;

use App\Models\BrbaUser;
use App\Models\GeneralNotification;

interface ApiServiceInterface
{
    public function isAvailable(): bool;

    public function createBrbaUser(BrbaUser $brbaUser): bool;

    public function updateBrbaUser(BrbaUser $user): bool;

    public function getOrganisations(): array;

    public function getOrganisation(string $agbCode): object|null;

    public function deactivate(BrbaUser $user): void;

    public function activate(BrbaUser $user): void;

    public function reset(BrbaUser $user, ?string $password): void;

    public function syncBrbaUser(BrbaUser $user): void;

    public function syncNewBrbaUpdates(): void;

    /**
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function getVaccineBatches(): array;

    /**
     * @param array $vaccineBatch
     *
     * @return bool
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function createVaccineBatch(array $vaccineBatch): bool|array;

    public function fetchAccountJobs(): array;

    public function fetchAccountJob(string $id): ?\stdClass;

    public function fetchAccountJobsHistory(): array;

    public function resetCacheKeys(string $key = null): void;

    public function acceptAccountJob(string $id, string $email): bool;

    public function rejectAccountJob(string $id, string $email): bool;

    public function updateOrganisation(string $id, string $agbCode, string $label): bool;

    public function createOrganisation(string $agbCode, string $label): bool;

    public function createGeneralNotification(GeneralNotification $generalNotification): bool;

    public function updateGeneralNotification(GeneralNotification $generalNotification): bool;

    public function deleteGeneralNotification(GeneralNotification $generalNotification): bool;

    /**
     * @return mixed[]
     */
    public function fetchAccountRequests(): array;
}
