<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    /**
     * Render's free plan has no Shell access, so this command is run on boot
     * with ADMIN_EMAIL / ADMIN_PASSWORD to create or promote an admin account.
     *
     * @var string
     */
    protected $signature = 'app:create-admin
                            {--email= : Email address of the account}
                            {--name= : Display name for a new account}
                            {--password= : Password for a new account}';

    /**
     * @var string
     */
    protected $description = 'Create an administrator account or promote an existing user';

    public function handle(): int
    {
        $email = $this->option('email') ?: env('ADMIN_EMAIL');

        if (! $email) {
            $this->info('ADMIN_EMAIL is not set; skipping admin creation.');

            return self::SUCCESS;
        }

        $user = User::withTrashed()->where('email', $email)->first();

        if ($user) {
            if ($user->trashed()) {
                $user->restore();
            }

            // forceFill bypasses $fillable so this also works if the role
            // column is ever guarded.
            $user->forceFill(['role' => 'admin'])->save();

            $this->info("Promoted {$email} to admin.");

            return self::SUCCESS;
        }

        $password = $this->option('password') ?: env('ADMIN_PASSWORD');

        if (! $password) {
            $this->warn("User {$email} does not exist and no admin password was provided; skipping.");

            return self::SUCCESS;
        }

        User::create([
            'name' => $this->option('name') ?: env('ADMIN_NAME', 'Administrator'),
            'email' => $email,
            'password' => $password, // hashed by the model cast
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->info("Created admin account {$email}.");

        return self::SUCCESS;
    }
}
