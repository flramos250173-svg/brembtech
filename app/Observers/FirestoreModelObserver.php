<?php

namespace App\Observers;

use App\Services\FirestoreMirror;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Database\Eloquent\Model;

class FirestoreModelObserver implements ShouldHandleEventsAfterCommit
{
    public function created(Model $model): void { app(FirestoreMirror::class)->save($model); }
    public function updated(Model $model): void { app(FirestoreMirror::class)->save($model); }
    public function trashed(Model $model): void { app(FirestoreMirror::class)->save($model); }
    public function restored(Model $model): void { app(FirestoreMirror::class)->save($model); }

    public function deleted(Model $model): void
    {
        if (! method_exists($model, 'trashed') || ! $model->trashed()) app(FirestoreMirror::class)->delete($model);
    }

    public function forceDeleted(Model $model): void { app(FirestoreMirror::class)->delete($model); }
}
