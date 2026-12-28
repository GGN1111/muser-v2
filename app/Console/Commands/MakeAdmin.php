<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'muser:make-admin {email : Email of an existing account}';

    protected $description = 'Give an existing account access to the admin area';

    public function handle(): int
    {
        $user = User::firstWhere('email', $this->argument('email'));

        if (! $user) {
            $this->error('No account uses that email. Register it in the app first.');

            return self::FAILURE;
        }

        // is_admin is not fillable, so it can never be set from a form.
        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$user->name} is now an admin.");

        return self::SUCCESS;
    }
}
