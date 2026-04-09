<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Exceptions\UserException;
use App\Models\BrbaUser;
use App\Models\Screening;
use App\Role;
use App\Services\UserGeneratorService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Connection;

/**
 * Intended for single time use only when launching production VIEP
 *
 * @SuppressWarnings(PHPMD.LongVariable)
 */
class MigrateKeiko extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:keiko';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from keiko database';

    /**
     * @var Connection
     */
    protected $keikoDbConnection;

    /**
     * @var Connection
     */
    protected $backendDbConnection;

    /**
     * @var array
     */
    protected $brbaUserKeikoFieldMapping = [
        'fullname' => [
            'encrypted' => true
        ],
        'email' => [
            'encrypted' => false
        ],
        'phonenumber' => [
            'encrypted' => true
        ],
        'location' => [
            'encrypted' => true
        ],
        'address' => [
            'encrypted' => true
        ],
        'zipcode' => [
            'encrypted' => true
        ],
        'city' => [
            'encrypted' => true
        ],
        'created_at' => [
            'encrypted' => false
        ],
        'last_modified_at' => [
            'encrypted' => false
        ],
        'status' => [
            'encrypted' => false
        ],
        'is_deleted' => [
            'encrypted' => false
        ],
        'deleted_at' => [
            'encrypted' => false
        ],
        'zeiko_id' => [
            'encrypted' => false
        ],
        'created_by_id' => [
            'encrypted' => false
        ],
        'deleted_by_id' => [
            'encrypted' => false
        ],
        'last_modified_by_id' => [
            'encrypted' => false
        ],
        'blake2b_field' => [
            'encrypted' => false
        ],
        'housenumber' => [
            'encrypted' => true
        ],
        'account_request_id' => [
            'encrypted' => false
        ],
        'country_id' => [
            'encrypted' => false
        ],
        'is_admin' => [
            'encrypted' => false
        ],
        'is_auditor' => [
            'encrypted' => false
        ],
        'user_function' => [
            'encrypted' => false
        ],
        'active' => [
            'encrypted' => false
        ],
        'organisation_agb_code' => [
            'encrypted' => false
        ],
    ];

    /**
     * @var UserGeneratorService $userGeneratorService
     */
    protected UserGeneratorService $userGeneratorService;

    /**
     * @var string
     */
    protected string $key;

    /**
     * @param UserGeneratorService $userGeneratorService
     */
    public function __construct(UserGeneratorService $userGeneratorService)
    {
        parent::__construct();

        $this->userGeneratorService = $userGeneratorService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $migrateBrbaUsers = $this->confirm('Do you want to migrate BRBA users from keiko_db?');

        if ($migrateBrbaUsers) {
            $this->handleBrbaUsers();
        }

        $migrateScreenings = $this->confirm('Do you want to migrate Screenings from backend_db?');

        if ($migrateScreenings) {
            $this->handleScreenings();
        }

        return 0;
    }

    /**
     * @return mixed
     */
    private function handleBrbaUsers()
    {
        if (!$this->connectKeikoDb()) {
            $this->error('Failed to setup keiko_db connection. Cancelling BRBA users migration');

            return false;
        }

        $this->key = base64_decode(
            $this->ask(
                'Please enter keiko NACL_FIELDS_KEY encoded in Base64, leave blank to use DATABASE_AT_REST_KEY:',
                (string) env('DATABASE_AT_REST_KEY')
            )
        );

        $locationAdministrators = $this->keikoDbConnection->table(
            'locationadministrator_management_locationadministrator'
        )->get();

        foreach ($locationAdministrators as $locationAdministrator) {
            $locationAdministrator = $this->decryptLocationAdministrator($locationAdministrator);

            $address = [
                'location' => $locationAdministrator->location ?? '',
                'street'   => $locationAdministrator->address ?? '',
                'housenr'  => $locationAdministrator->housenumber ?? '',
                'zipcode'  => $locationAdministrator->zipcode ?? '',
                'city'     => $locationAdministrator->city ?? '',
                'country'  => $locationAdministrator->country_id ?? '',
                'phone'    => $locationAdministrator->phonenumber ?? '',
            ];

            $roles = [];
            if ($locationAdministrator->is_admin) {
                $roles[] = Role::ADMIN;
            }

            try {
                [$user, ] = $this->userGeneratorService->createNewUser(
                    class: BrbaUser::class,
                    email: $locationAdministrator->email,
                    name: $locationAdministrator->fullname,
                    address: $address,
                    roles: $roles,
                    sendToAmp: false
                );

                $user->active = $locationAdministrator->active;
                $user->agbcode = $locationAdministrator->organisation_agb_code;
                $user->created_at = $locationAdministrator->created_at;
                $user->updated_at = $locationAdministrator->last_modified_at;
                $user->screening_success = true;
                $user->screen_completed_at = Carbon::now();
                /*
                 * KEIKO status:
                 * INITIALIZED = 0
                 * WAITING_FOR_CREDENTIALS = 1
                 * FINALIZED = 2
                 * PRINTED = 3
                 * CHANGED = 4
                 * FAILED = 5
                 */
                if ($locationAdministrator->status === 2) {
                    $user->synced_to_frontend = true;
                } elseif ($locationAdministrator->status === 3) {
                    $user->synced_to_frontend = true;
                    $user->downloaded_at = Carbon::now();
                }

                $user->save();
            } catch (UserException $userException) {
                $this->info('Error message (' . $locationAdministrator->email . '): ' . $userException->getMessage());
            }
        }
    }

    /**
     * @return mixed
     *
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    private function handleScreenings()
    {
        if (!$this->connectBackendDb()) {
            $this->error('Failed to setup backend_db connection. Cancelling screening migration');

            return false;
        }

        $accountRequests = $this->backendDbConnection->table(
            'account_requests'
        )->get();

        foreach ($accountRequests as $accountRequest) {
            $screening = Screening::where('request_id', $accountRequest->external_id)->first();
            if ($screening) {
                // Screening already exists
                continue;
            }

            $statusMapping = [
                "new" => Screening::NEW,
                "screening_in_process" => Screening::FIRST,
                "screened" => Screening::SECOND,
                "approved" => Screening::APPROVED,
                "denied" => Screening::REJECTED,
                "revoked" => Screening::REJECTED,
            ];

            $requestData = json_decode($accountRequest->request_data, true);

            foreach ($requestData['organisations'] as $key => $organisation) {
                // Rename obsolete field names
                if (data_get('company', $organisation)) {
                    $organisation['practice_name'] = data_get($organisation, 'company');
                    unset($organisation['company']);
                }
                $organisation['practice_name'] = data_get($organisation, 'practice_name', '');

                if (data_get('phone', $organisation)) {
                    $organisation['practice_phone'] = data_get($organisation, 'phone');
                    unset($organisation['phone']);
                }
                $organisation['practice_phone'] = data_get($organisation, 'practice_phone', '');

                if (data_get('commerce_code', $organisation)) {
                    $organisation['commerce_number'] = data_get($organisation, 'commerce_code');
                    unset($organisation['commerce_code']);
                }
                $organisation['commerce_number'] = data_get($organisation, 'commerce_number', '');

                // Set kvk_info to null due to new privacy requirements. It will be filled when re(screening)
                $organisation['kvk_info'] = null;

                $requestData['organisations'][$key] = $organisation;
            }

            // Remove legacy data
            unset($requestData['bsn']);

            $screening = new Screening([
                'name' => $requestData['name'],
                'email' => $requestData['email'],
                'organisation' => $requestData['organisations'][0]['practice_name'] ?? '',
                'status' => $statusMapping[$accountRequest->status],
                'request_id' => $accountRequest->external_id,
                'request_data' => $requestData,
            ]);

            $responseData = json_decode($accountRequest->response_data, true);
            if ($responseData) {
                $fieldChecks = [
                    "physician_name" => $responseData['physician']['Naam'][0] ? 'accept' : 'not checked',
                    "physician_email" => $responseData['physician']['Email'][0] ? 'accept' : 'not checked',
                    "physician_phone" => $responseData['physician']['Telefoon'][0] ? 'accept' : 'not checked',
                    "physician_org" => null, // Not available in keiko
                    "physician_date" => null, // Not available in keiko
                    "meta_ip" => null, // Not available in keiko
                    "meta_ua" => null, // Not available in keiko
                    "delivery_name" => null, // Not available in keiko
                    "delivery_zipcode" => null, // Not available in keiko
                    "delivery_housenr" => null, // Not available in keiko
                    "delivery_bag" => null, // Not available in keiko
                    "org" => [
                        [
                            "name" => $responseData['organisation']['Naam0'][0] ? 'accept' : 'not checked',
                            "phone" => null, // Not available in keiko
                            "commerce_nr" =>
                                $responseData['organisation']['commerce_number0'][0] ? 'accept' : 'not checked',
                            "zipcode" => $responseData['organisation']['Postcode0'][0] ? 'accept' : 'not checked',
                            "housenr" => $responseData['organisation']['Huisnummer0'][0] ? 'accept' : 'not checked',
                            "bag" => null, // Not available in keiko
                            "kvk" => null  // Not available in keiko
                        ]
                    ]
                ];

                $screening->field_checks = $fieldChecks;
            }

            $screening->created_at = $accountRequest->created_at;
            $screening->updated_at = $accountRequest->updated_at;
            $screening->save();
        }
    }

    /**
     * @param object $locationAdministrator
     *
     * @return mixed
     */
    private function decryptLocationAdministrator($locationAdministrator)
    {
        foreach ($this->brbaUserKeikoFieldMapping as $brbaUserKeikoField => $brbaUserMap) {
            if (data_get($brbaUserMap, 'encrypted')) {
                $locationAdministrator->$brbaUserKeikoField =
                    $this->decryptData(stream_get_contents($locationAdministrator->$brbaUserKeikoField));
            }
        }

        return $locationAdministrator;
    }

    /**
     * @param string|false $data
     *
     * @return false|string
     * @throws \SodiumException
     */
    private function decryptData($data)
    {
        if ($data === false) {
            return false;
        }

        $nonce = mb_substr($data, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES, '8bit');
        $encryptedData = mb_substr($data, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES, null, '8bit');

        return sodium_crypto_secretbox_open($encryptedData, $nonce, $this->key);
    }

    /**
     * @return bool
     */
    private function connectKeikoDb(): bool
    {
        config(['database.connections.keiko_db' => [
            'driver' => $this->ask('Please enter keiko_db driver:', 'pgsql'),
            'host' => $this->ask('Please enter keiko_db host:', (string) env('DB_HOST', '127.0.0.1')),
            'port' => $this->ask('Please enter keiko_db port:', (string) env('DB_PORT', '5432')),
            'database' => $this->ask('Please enter keiko_db database name:', 'keiko_db'),
            'username' => $this->ask('Please enter keiko_db username:'),
            'password' => $this->ask('Please enter keiko_db password:'),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'keiko',
            'sslmode' => env('DB_SSLMODE', 'prefer'),
            'sslrootcert' => env('DB_SSLROOTCERT', null),
            'sslcert' => env('DB_SSLCERT', null),
            'sslkey' => env('DB_SSLKEY', null)
        ]]);

        $this->keikoDbConnection = \DB::connection('keiko_db');

        try {
            $this->keikoDbConnection->getPDO();

            return true;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            if ($this->confirm('keiko_db connection failed, do you want to retry the database configuration?')) {
                $this->connectKeikoDb();
            }
        }
        return false;
    }

    /**
     * @return bool
     */
    private function connectBackendDb(): bool
    {
        config(['database.connections.backend_db' => [
            'driver' => $this->ask('Please enter backend_db driver:', 'pgsql'),
            'host' => $this->ask('Please enter backend_db host:', (string) env('DB_HOST', '127.0.0.1')),
            'port' => $this->ask('Please enter backend_db port:', (string) env('DB_PORT', '5432')),
            'database' => $this->ask('Please enter backend_db database name:', 'backend_db'),
            'username' => $this->ask('Please enter backend_db username:'),
            'password' => $this->ask('Please enter backend_db password:'),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => env('DB_SSLMODE', 'prefer'),
            'sslrootcert' => env('DB_SSLROOTCERT', null),
            'sslcert' => env('DB_SSLCERT', null),
            'sslkey' => env('DB_SSLKEY', null)
        ]]);

        $this->backendDbConnection = \DB::connection('backend_db');

        try {
            $this->backendDbConnection->getPDO();

            return true;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            if ($this->confirm('backend_db connection failed, do you want to retry the database configuration?')) {
                $this->connectBackendDb();
            }
        }
        return false;
    }
}
