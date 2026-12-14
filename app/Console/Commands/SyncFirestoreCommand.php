<?php

namespace App\Console\Commands;

use App\Services\FirestoreMirror;
use Illuminate\Console\Command;

class SyncFirestoreCommand extends Command
{
    protected $signature = 'app:firestore-sync';
    protected $description = 'Initialize Firestore persistence or restore the local query cache';

    public function handle(FirestoreMirror $mirror): int
    {
        $this->info($mirror->restoreOrInitialize());
        $mirror->syncPublicImageUrls();
        return self::SUCCESS;
    }
}
