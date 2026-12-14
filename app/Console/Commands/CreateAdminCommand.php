<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\FirebaseAdminAuth;
use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    /**
     * Render's free plan has no Shell access, so this command is run on boot
     * with ADMIN_EMAIL / ADMIN_PASSWORD to create or promote both admin records.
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

    public function handle(FirebaseAdminAuth $firebase): int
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
        } else {
            $password = $this->option('password') ?: env('ADMIN_PASSWORD');

            if (! $password) {
                $this->warn("User {$email} does not exist and no admin password was provided; skipping.");

                return self::SUCCESS;
            }

            $user = User::create([
                'name' => $this->option('name') ?: env('ADMIN_NAME', 'Administrator'),
                'email' => $email,
                'password' => $password, // hashed by the model cast
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            $this->info("Created admin account {$email}.");
        }

        $password = $this->option('password') ?: env('ADMIN_PASSWORD');
        if ($password && config('firebase.sync_enabled')) {
            $firebase->upsertPasswordAccount($email, $password, $this->option('name') ?: env('ADMIN_NAME', 'Administrator'));
            $this->info('Seeded the matching Firebase Authentication admin account.');
            if ($firebase->enableGoogleProviderIfConfigured()) {
                $this->info('Enabled the existing Google sign-in provider configuration.');
            } else {
                $this->warn('Google sign-in needs its OAuth client configured once in Firebase Console.');
            }
        } elseif (! $password) {
            $this->warn('ADMIN_PASSWORD is not set; Firebase admin account was not seeded.');
        } else {
            $this->info('Firestore/Firebase sync is disabled; skipped Firebase admin provisioning.');
        }

        return self::SUCCESS;
    }
}
