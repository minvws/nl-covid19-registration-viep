<?php

declare(strict_types=1);

namespace App\Services\Api;

use App\Models\BrbaUser;
use App\Models\GeneralNotification;
use Illuminate\Support\Facades\Cache;

/**
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
class MockService implements ApiServiceInterface
{
    protected const BRBA_SYNC_KEY = 'brba_sync_since';
    protected const ACCOUNT_REQUEST_SYNC_KEY = 'account_request_sync_since';

    public function isAvailable(): bool
    {
        return true;
    }

    public function createBrbaUser(BrbaUser $brbaUser): bool
    {
        return true;
    }

    public function updateBrbaUser(BrbaUser $user): bool
    {
        return true;
    }

    public function getOrganisations(): array
    {
        return [
            (object)[
                "id" => "42afcf3d-e86b-43a5-9500-6a1e3dfa1805",
                "agb_code" => "123567234",
                "label" => "Organisation 1",
                "user_count" => 0,
                "admin_count" => 1
            ]
        ];
    }

    public function getOrganisation(string $agbCode): object|null
    {
        return (object)[
            "id" => "42afcf3d-e86b-43a5-9500-6a1e3dfa1805",
            "agb_code" => "123567234",
            "label" => "Organisation 1",
            "user_count" => 0,
            "admin_count" => 1
        ];
    }

    public function deactivate(BrbaUser $user): void
    {
    }

    public function activate(BrbaUser $user): void
    {
    }

    public function reset(BrbaUser $user, ?string $password): void
    {
    }

    // Fetches a single user from the BRBA API and updates it in the local database
    public function syncBrbaUser(BrbaUser $user): void
    {
    }

    // Fetches all new users from the BRBA API and creates them in the local database
    public function syncNewBrbaUpdates(): void
    {
    }

    /**
     * Populates a BrbaUser model with data from the BRBA API
     *
     * @param BrbaUser $user
     * @param array $data
     * @return void
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    protected function populate(BrbaUser $user, array $data): void
    {
    }

    /**** Vaccine Batches ****/
    /**
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function getVaccineBatches(): array
    {
        return [
            [
                "hpk_code" => "2924528",
                "product_name" => "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
                "lot_number" => "EJ6795",
                "entry_date" => "2021-01-03T23:00:00.000000Z",
                "expiration_date" => "2021-04-29T22:00:00.000000Z",
            ]
        ];
    }

    /**
     * @param array $vaccineBatch
     *
     * @return bool|array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function createVaccineBatch(array $vaccineBatch): bool|array
    {
        return true;
    }

    public function fetchAccountJobs(): array
    {
        return [
            (object)[
                "id"          => "b09b42ea-2ea0-44a1-859f-58e146e0426c",
                "user_table"  => "administrators",
                "job_type"    => "reset_credentials",
                "failed"      => "",
                "email"       => "admin@brba.nl",
                "created_at"  => 1675684753,
                "updated_at"  => 1675684753,
                "resolved_at" => "",
                "response"    => ""
            ]
        ];
    }

    public function fetchAccountJob(string $id): ?\stdClass
    {
        return (object)[
            "id"          => $id,
            "user_table"  => "administrators",
            "job_type"    => "reset_credentials",
            "failed"      => "",
            "email"       => "admin@brba.nl",
            "created_at"  => 1675684753,
            "updated_at"  => 1675684753,
            "resolved_at" => "",
            "response"    => ""
        ];
    }

    public function fetchAccountJobsHistory(): array
    {
        return [
            (object)[
                "id"          => "b09b42ea-2ea0-44a1-859f-58e146e0426c",
                "user_table"  => "administrators",
                "job_type"    => "reset_credentials",
                "failed"      => 1,
                "email"       => "admin@brba.nl",
                "created_at"  => 1675684753,
                "updated_at"  => 1675684753,
                "resolved_at" => 1675638000,
                "response"    => "Rejected by admin@viep.nl"
            ]
        ];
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
        return true;
    }

    public function rejectAccountJob(string $id, string $email): bool
    {
        return true;
    }

    public function updateOrganisation(string $id, string $agbCode, string $label): bool
    {
        return true;
    }

    public function createOrganisation(string $agbCode, string $label): bool
    {
        return true;
    }

    public function createGeneralNotification(GeneralNotification $generalNotification): bool
    {
        return true;
    }

    public function updateGeneralNotification(GeneralNotification $generalNotification): bool
    {
        return true;
    }

    public function deleteGeneralNotification(GeneralNotification $generalNotification): bool
    {
        return true;
    }

    /**
     * @return mixed[]
     */
    public function fetchAccountRequests(): array
    {
        return [
            (object)[
                "id" => "af7340f1-13f5-4f34-a3e6-07f9bebd7c15",
                "keyid_server" => "2DEC916169374436FEADA19031CDB6F55EC22707",
                "keyid_client" => "97aa943c08782afc31db5ba2274f15832a8c8f1f135a1fa064e09d4804d5bedf",
                "registration" => "-----BEGIN CMS-----
MIIEmgYJKoZIhvcNAQcDoIIEizCCBIcCAQAxggFOMIIBSgIBADAyMBoxGDAWBgNV
BAMMD3Rlc3RDZXJ0aWZpY2F0ZQIULeyRYWk3RDb+raGQMc229V7CJwcwDQYJKoZI
hvcNAQEBBQAEggEAS1H1joPkFAZXyqTCU8CXFImjloMBxakWLJ+fWV63GfJdlpWL
lcYM+4SNa2P1mmfvdv85OIwgEkn79kBPhxirzTVG2GQFseSgfQEvUA6WMk5hZyqT
2QWY8dgnOSCAliCovPd/s2C0td4txj2xk1YfvsXAOI3z55QQvruZdsfQNjy9Rqib
tL61c0XKHALsk9xhCe4FIQ5ROryoa8Hcadx0O8ti7YS/0SHz3ENG42Vqe5cY71As
YB5T/yXXiqe7u6gJNjnrv7xyFBllo/K6O7oYBmf8DWzsCwF6NmivcXoHMB6L3qIw
H7Ra32MLQDNQ8wpg4NqmoxL0KN1YK5NSdFBllTCCAy4GCSqGSIb3DQEHATAdBglg
hkgBZQMEASoEEKKEO4NsbgFtbb5os4lwxmKAggMAnHFZkTL0BwlnHK9+LsUmL92I
Jdecxf8FqV6oDJZVt0MNBo3tvDmasRLdpJmHq87fIEJE6nt4iCXZNciAzeirgOKv
V6emRAIUGhZuMDqiU9tCewzxep1Q05mq5JKZCavNTPJ1Nij/oB1gkjLOi03QiYHl
sL3GxA/apLgcPvpbfdQ7gyea2gfwvHlykX3m/XT7j1SrNWAlqhsORaYbYh8c3W2j
XlAgLmvWYQ3QzZAaiOS+I0qPtga87XBq73jmotRwi7Oc3rZ97bijDGHgsfIRb4Tv
OClHQccpOjWloDJdGaYobWryuP8ClBwVoFD3hYfgFntarpbkNlsiU9QKDDbpGMS/
nxeOjbxfxztu4lADM1EtJGi6w1PrHkkj+SmdPGfEHOUt6OQaTwzhZfhGWLbfrWTq
nvOOkfJY7XpCVEN7kUkKFrWV8xoR5CQWyNkfjiqn8TUxwtjmp5SGSygwpLvkzFwE
tX2Vp/WYhbm8fsc+KZ18Nsjei+9CFrRjXyNKMzu3JoLy1GiEj3Q5NF4PBkzM+baD
eMcmYvhiI13vQFvqigLVzPq5ASIvPGC5f1Q76yIOVYTnp0UZPNj7VJnmfaHUTbPI
tbXjsQ+jpvRGyjbVUTaL7TD9+ikmTLxrinenrMmeXTCOCV0ZNOPiX+LUS35YknIy
pr6iIoCGJFCRdPTD6GurbBZKPFBqgeVARmhBQtf+gy87w+mV1SwwHDZxZd3FLFKv
o9q3DE9cl5tbJJZTMAYE1rA7hmFii1Rkjsx+osAJpLM4jRiBbsPEFteCC5FJUUEm
EjWMBTyQmsAShFwF9usQO/Oqsupv0o9VGgpV+oNgYi5rZaXpe/3JoDM2Z+/+B0LX
Z3hZ8ANfZigv+RZNT1D66hBJT3XqWzLlN8mFlrqjtCSStgMPo6yVANmymc7o92Vw
2g8xxRR8yZUEaFTs4rD76m2TAWhklmiAy3PP8WlQwb7S21Suo9vmDPPqD4J+TOny
b37/y9Rkm3PlCGPAJXjkm+RVZedbMI/J0SxLDfKY
-----END CMS-----",
                "synchronised_at" => "",
                "synchronised" => ""
            ]
        ];
    }
}
