<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FirestoreMirror
{
    private const TABLES = [
        'users', 'products', 'orders', 'order_items', 'payments', 'product_comments', 'activity_logs',
    ];

    private const DELETE_ORDER = [
        'product_comments', 'activity_logs', 'payments', 'order_items', 'orders', 'products', 'users',
    ];

    public function __construct(private FirestoreDocumentStore $store) {}

    public function save(Model $model): void
    {
        if (! $this->store->isEnabled() || ! in_array($model->getTable(), self::TABLES, true) || ! $model->getKey()) return;

        $this->store->set($model->getTable(), (string) $model->getKey(), $model->getAttributes());
    }

    public function delete(Model $model): void
    {
        if (! $this->store->isEnabled() || ! in_array($model->getTable(), self::TABLES, true) || ! $model->getKey()) return;

        $this->store->delete($model->getTable(), (string) $model->getKey());
    }

    public function syncAfterCommit(string $table, int|string $id): void
    {
        DB::afterCommit(function () use ($table, $id): void {
            $row = DB::table($table)->where('id', $id)->first();
            if ($row) {
                $this->store->set($table, (string) $id, (array) $row);
            } else {
                $this->store->delete($table, (string) $id);
            }
        });
    }

    public function restoreOrInitialize(): string
    {
        if (! $this->store->isEnabled()) {
            throw new RuntimeException('Firestore mirroring must be enabled before deploying this service.');
        }

        $initialized = $this->store->get('_app_meta', 'sqliteMirrorInitialized');
        if (! $initialized) {
            foreach (self::TABLES as $table) {
                foreach (DB::table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row) as $row) {
                    $this->store->set($table, (string) $row['id'], $row);
                }
            }
            $this->store->set('_app_meta', 'sqliteMirrorInitialized', ['initialized_at' => now()->toIso8601String()]);

            return 'Initialized Firestore from the existing relational database.';
        }

        $rowsByTable = [];
        foreach (self::TABLES as $table) $rowsByTable[$table] = $this->store->all($table);

        DB::transaction(function () use ($rowsByTable): void {
            foreach (self::DELETE_ORDER as $table) DB::table($table)->delete();

            foreach (self::TABLES as $table) {
                foreach (array_chunk($rowsByTable[$table], 250) as $rows) {
                    if ($rows !== []) DB::table($table)->insertOrIgnore($rows);
                }
            }
        });

        return 'Restored relational query cache from Firestore.';
    }
}
