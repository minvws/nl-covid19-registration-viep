<?php

declare(strict_types=1);

namespace App\Services\Api;

use App\Models\BrbaUser;
use App\Models\GeneralNotification;
use App\Role;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Uid\Uuid;

/**
 * Class ApiService
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
class ApiService implements ApiServiceInterface
{
    protected Client $client;

    protected const BRBA_SYNC_KEY = 'brba_sync_since';
    protected const ACCOUNT_REQUEST_SYNC_KEY = 'account_request_sync_since';

    protected ?array $jobsCache = null;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function isAvailable(): bool
    {
        try {
            // @TODO: make sure we have a /ping or /health endpoint
            $this->client->get('/users', [
                'http_errors' => false,
            ]);

            return true;
        } catch (GuzzleException $e) {
            // Fall through
        }
        return false;
    }

    public function createBrbaUser(BrbaUser $brbaUser): bool
    {
        $data = [
            'name' => $brbaUser->name,
            'email' => $brbaUser->email,
            'is_admin' => $brbaUser->hasRole(Role::ADMIN),
            'agb_code' => $brbaUser->agbcode,
            'password' => $brbaUser->credentials->password,
            'two_factor_secret' => decrypt($brbaUser->two_factor_secret ?? ''),
            'two_factor_recovery_codes' => decrypt($brbaUser->two_factor_recovery_codes ?? ''),
        ];

        $response = $this->client->post('/user', [
            'json' => $data,
            'http_errors' => false,
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not create user in API', [
                'user' => $brbaUser->email,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }

        return ($response->getStatusCode() === 200);
    }

    public function updateBrbaUser(BrbaUser $user): bool
    {
        $data = [
            'name' => $user->name,
            'is_admin' => $user->hasRole(Role::ADMIN),
            'agb_code' => $user->agbcode,
        ];

        $response = $this->client->post('/user/' . urlencode($user->email), [
            'json' => $data,
            'http_errors' => false,
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not update user in API', [
                'user' => $user->email,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }

        return ($response->getStatusCode() === 200);
    }

    public function getOrganisations(): array
    {
        try {
            $response = $this->client->get('/organisations', [
                'http_errors' => false,
            ]);

            if ($response->getStatusCode() !== 200) {
                Log::warning('Could not get organisations from API', [
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return [];
            }

            return json_decode($response->getBody()->getContents(), false, flags: JSON_THROW_ON_ERROR);
        } catch (GuzzleException $e) {
            Log::warning('Could not get organisations from API', [
                'exception' => $e->getMessage(),
            ]);

            return [];
        }
    }

    public function getOrganisation(string $agbCode): object|null
    {
        $organisations = collect($this->getOrganisations());

        return $organisations->where('agb_code', $agbCode)->first();
    }

    public function deactivate(BrbaUser $user): void
    {
        $response = $this->client->post('/user/' . urlencode($user->email) . '/deactivate', [
            'http_errors' => false,
            'json' => [],
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not deactivate user in API', [
                'user' => $user->email,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }
    }

    public function activate(BrbaUser $user): void
    {
        $response = $this->client->post('/user/' . urlencode($user->email) . '/activate', [
            'http_errors' => false,
            'json' => [],
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not activate user in API', [
                'user' => $user->email,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }
    }

    public function reset(BrbaUser $user, ?string $password): void
    {
        $response = $this->client->post('/user/' . urlencode($user->email) . '/reset', [
            'http_errors' => false,
            'json' => [
                'password' => $password,
                'two_factor_secret' => decrypt($user->two_factor_secret ?? ''),
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::warning('Could not reset user in API', [
                'user' => $user->email,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
        }
    }

    // Fetches a single user from the BRBA API and updates it in the local database
    public function syncBrbaUser(BrbaUser $user): void
    {
        try {
            $response = $this->client->get('/user/' . urlencode($user->email), [
                'http_errors' => false,
            ]);

            if ($response->getStatusCode() !== 200) {
                Log::warning('Could not get user from API', [
                    'user' => $user->email,
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return;
            }

            $data = json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
            $this->populate($user, $data);
        } catch (GuzzleException) {
            // fallthrough. This is fine.
        }
    }

    // Fetches all new users from the BRBA API and creates them in the local database
    public function syncNewBrbaUpdates(): void
    {
        try {
            $now = time();
            $since = Cache::get(self::BRBA_SYNC_KEY, 0);

            // Iterate pages until we get an empty page
            $page = 1;

            do {
                $response = $this->client->get('/users', [
                    'http_errors' => false,
                    'query' => [
                        'since' => $since,
                        'page' => $page,
                    ],
                ]);

                // Next page
                $page++;

                if ($response->getStatusCode() != 200) {
                    Log::warning("Could not get users from API", [
                        'since' => $since,
                        'page' => $page,
                        'http_code' => $response->getStatusCode(),
                        'response' => $response->getBody()->getContents(),
                    ]);

                    break;
                }

                $result = json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
                foreach ($result['entries'] as $data) {
                    $user = BrbaUser::whereEmail($data['email'])->first();
                    if (!$user) {
                        $user = new BrbaUser();
                    }
                    $this->populate($user, $data);
                }
                // phpmd won't let us use count($result['entries']) directly
                $cnt = count($result['entries']);
            } while ($cnt !== 0);

            Cache::put(self::BRBA_SYNC_KEY, $now);
        } catch (GuzzleException) {
            // fallthrough. This is fine.
        }
    }

    // Populates a BrbaUser model with data from the BRBA API
    protected function populate(BrbaUser $user, array $data): void
    {
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->agbcode = $data['agb_code'] ?? null;
        $user->active = $data['active'];
        $user->org_name = $data['organisation']['name'] ?? null;

        $roles = [];
        if ($data['is_admin']) {
            $roles[] = Role::ADMIN;
        }
        $user->roles = $roles;

        $user->save();
    }

    /**** Vaccine Batches ****/
    /**
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function getVaccineBatches(): array
    {
        try {
            $response = $this->client->get('/vaccine-batches', [
                'http_errors' => false,
            ]);

            if ($response->getStatusCode() !== 200) {
                Log::warning('Could not get vaccine batches from API', [
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return [];
            }

            return json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
        } catch (GuzzleException) {
            Log::warning('Could not get vaccine batches from API');
            return [];
        }
    }

    /**
     * @param array $vaccineBatch
     *
     * @return bool|array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function createVaccineBatch(array $vaccineBatch): bool|array
    {
        $response = $this->client->post('/vaccine-batches', [
            'http_errors' => false,
            'json'        => $vaccineBatch
        ]);

        if ($response->getStatusCode() === 422) {
            // Validation error
            $validationErrors = json_decode($response->getBody()->getContents(), true);
            Log::warning('Could not create vaccine batch in API', [
                'http_code' => $response->getStatusCode(),
                'response' => $validationErrors,
            ]);

            return $validationErrors;
        }

        if ($response->getStatusCode() !== 200) {
            // Api error
            $jsonErrors = json_decode($response->getBody()->getContents());
            Log::warning('Could not create vaccine batch in API', [
                'http_code' => $response->getStatusCode(),
                'response' => $jsonErrors,
            ]);

            return false;
        }

        return true;
    }

    public function fetchAccountJobs(): array
    {
        try {
            if ($this->jobsCache) {
                return $this->jobsCache;
            }

            $response = $this->client->get('/account_jobs', [
                'http_errors' => false,
                'query' => [],
            ]);

            if ($response->getStatusCode() != 200) {
                Log::warning('Could not get account jobs from API', [
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return [];
            }

            $this->jobsCache = json_decode($response->getBody()->getContents(), false, flags: JSON_THROW_ON_ERROR);

            return $this->jobsCache;
        } catch (GuzzleException $e) {
            Log::warning('Could not get account jobs from API', [
                'exception' => $e,
            ]);

            return [];
        }
    }

    public function fetchAccountJob(string $id): ?\stdClass
    {
        try {
            $response = $this->client->get("/account_jobs/entry/{$id}", [
                'http_errors' => false,
                'query' => [],
            ]);

            if ($response->getStatusCode() != 200) {
                Log::warning('Could not get account job from API', [
                    'account-job-id' => $id,
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return null;
            }

            return json_decode($response->getBody()->getContents(), false, flags: JSON_THROW_ON_ERROR);
        } catch (GuzzleException $e) {
            Log::warning('Could not get account job from API', [
                'account-job-id' => $id,
                'exception' => $e,
            ]);

            return null;
        }
    }


    public function fetchAccountJobsHistory(): array
    {
        try {
            $response = $this->client->get('/account_jobs/history', [
                'http_errors' => false,
                'query' => [],
            ]);

            if ($response->getStatusCode() != 200) {
                Log::warning('Could not get account jobs history from API', [
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return [];
            }

            return json_decode($response->getBody()->getContents(), false, flags: JSON_THROW_ON_ERROR);
        } catch (GuzzleException $e) {
            Log::warning('Could not get account jobs history from API', [
                'exception' => $e,
            ]);

            return [];
        }
    }

    public function resetCacheKeys(string $key = null): void
    {
        if ($key === null) {
            Cache::forget(self::BRBA_SYNC_KEY);
            Cache::forget(self::ACCOUNT_REQUEST_SYNC_KEY);
        } else {
            Cache::forget($key);
        }
    }

    public function acceptAccountJob(string $id, string $email): bool
    {
        $response = $this->client->post("/account_jobs/entry/{$id}/accept", [
            'http_errors' => false,
            'json' => [
                'email' => $email,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not accept account job from API', [
                'account-job-id' => $id,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function rejectAccountJob(string $id, string $email): bool
    {
        $response = $this->client->post("/account_jobs/entry/{$id}/reject", [
            'http_errors' => false,
            'json' => [
                'email' => $email,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not reject account job from API', [
                'account-job-id' => $id,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function updateOrganisation(string $id, string $agbCode, string $label): bool
    {
        $response = $this->client->post("/organisation/entry/{$id}", [
            'http_errors' => false,
            'json' => [
                'label' => $label,
                'agb_code' => $agbCode,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not update organisation in API', [
                'organisation-id' => $id,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function createOrganisation(string $agbCode, string $label): bool
    {
        $response = $this->client->post("/organisation", [
            'http_errors' => false,
            'json' => [
                'id' => (string)Uuid::v4(),
                'label' => $label,
                'agb_code' => $agbCode,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not create organisation in API', [
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function createGeneralNotification(GeneralNotification $generalNotification): bool
    {
        $response = $this->client->post("/general-notification", [
            'http_errors' => false,
            'json' => [
                'uuid' => $generalNotification->uuid,
                'title' => [
                    'nl' => $generalNotification->getFieldTranslation('title', 'nl'),
                    'en' => $generalNotification->getFieldTranslation('title', 'en')
                ],
                'description' => [
                    'nl' => $generalNotification->getFieldTranslation('description', 'nl'),
                    'en' => $generalNotification->getFieldTranslation('description', 'en')
                ],
                'category' => $generalNotification->category,
                'notification_class' => $generalNotification->notification_class,
                'start_date' => $generalNotification->start_date,
                'end_date' => $generalNotification->end_date,
                'needs_confirmation' => $generalNotification->needs_confirmation,
                'is_enabled' => $generalNotification->is_enabled,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not create general notification in API', [
                'general-notification-uuid' => $generalNotification->uuid,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function updateGeneralNotification(GeneralNotification $generalNotification): bool
    {
        $response = $this->client->post("/general-notification/{$generalNotification->uuid}", [
            'http_errors' => false,
            'json' => [
                'title' => [
                    'nl' => $generalNotification->getFieldTranslation('title', 'nl'),
                    'en' => $generalNotification->getFieldTranslation('title', 'en')
                ],
                'description' => [
                    'nl' => $generalNotification->getFieldTranslation('description', 'nl'),
                    'en' => $generalNotification->getFieldTranslation('description', 'en')
                ],
                'category' => $generalNotification->category,
                'notification_class' => $generalNotification->notification_class,
                'start_date' => $generalNotification->start_date,
                'end_date' => $generalNotification->end_date,
                'needs_confirmation' => $generalNotification->needs_confirmation,
                'is_enabled' => $generalNotification->is_enabled,
            ],
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not update general notification in API', [
                'general-notification-uuid' => $generalNotification->uuid,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    public function deleteGeneralNotification(GeneralNotification $generalNotification): bool
    {
        $response = $this->client->delete("/general-notification/{$generalNotification->uuid}", [
            'http_errors' => false,
        ]);

        if ($response->getStatusCode() != 200) {
            Log::warning('Could not delete general notification in API', [
                'general-notification-uuid' => $generalNotification->uuid,
                'http_code' => $response->getStatusCode(),
                'response' => $response->getBody()->getContents(),
            ]);
            return false;
        }

        return $response->getStatusCode() == 200;
    }

    /**
     * @return mixed[]
     */
    public function fetchAccountRequests(): array
    {
        try {
            $now = time();
            $since = Cache::get(self::ACCOUNT_REQUEST_SYNC_KEY, 0);

            $response = $this->client->get('/account_requests?since=' . $since, [
                'http_errors' => false,
                'query' => [],
            ]);

            if ($response->getStatusCode() != 200) {
                Log::warning('Could not get account requests from API', [
                    'since' => $since,
                    'http_code' => $response->getStatusCode(),
                    'response' => $response->getBody()->getContents(),
                ]);

                return [];
            }

            Cache::put(self::ACCOUNT_REQUEST_SYNC_KEY, $now);

            return json_decode($response->getBody()->getContents(), false, flags: JSON_THROW_ON_ERROR);
        } catch (GuzzleException $e) {
            Log::warning('Could not get account requests from API', [
                'exception' => $e->getMessage(),
            ]);

            return [];
        }
    }
}
