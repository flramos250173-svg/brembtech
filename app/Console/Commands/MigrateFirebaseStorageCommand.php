<?php

namespace App\Console\Commands;

use App\Services\FirebaseStorage;
use Illuminate\Console\Command;

class MigrateFirebaseStorageCommand extends Command
{
    protected $signature = 'app:firebase-storage-migrate';
    protected $description = 'Copy existing local uploads to Firebase Storage without removing local copies';

    public function handle(FirebaseStorage $files): int
    {
        $this->info('Copied '.$files->migrateLocalFiles().' existing files to Firebase Storage.');
        return self::SUCCESS;
    }
}
