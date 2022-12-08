<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use App\Role;
use Illuminate\Console\Command;

class UpdateAdminUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:roles {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update roles of admin user by email';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email');
        if (!is_string($email)) {
            $this->error("Please enter a email address");
            return 1;
        }

        $user = User::whereEmail($email)->first();
        if (!$user) {
            $this->error("Could not find user with email " . $email);
            return 1;
        }

        $this->info("Currently the user has the following roles: " . implode(', ', $user->roles));
        $roles = $this->choice(
            'Which roles need to be applied?',
            Role::$mapping,
            null,
            null,
            true
        );

        $user->update(['roles' => $roles]);
        $this->info("Updated the roles of user " . $email . " to: " . implode(', ', $user->roles));

        return 0;
    }
}
