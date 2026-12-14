<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class FirestoreMirror
{
    private const TABLES = [
        'users', 'products', 'orders', 'order_items', 'payments', 'product_comments', 'activity_logs',
    ];

    private const DELETE_ORDER = [
        'product_comments', 'activity_logs', 'payments', 'order_items', 'orders', 'products', 'users',
    ];

    public function __construct(
        private FirestoreDocumentStore $store,
        private NeocitiesStorage $files,
    ) {}

    public function save(Model $model): void
    {
        if (! $this->store->isEnabled() || ! in_array($model->getTable(), self::TABLES, true) || ! $model->getKey()) return;

        $this->store->set(
            $model->getTable(),
            (string) $model->getKey(),
            $this->withPublicImageUrls($model->getTable(), $model->getAttributes()),
        );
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
                $this->store->set($table, (string) $id, $this->withPublicImageUrls($table, (array) $row));
            } else {
                $this->store->delete($table, (string) $id);
            }
        });
    }

    public function syncPublicImageUrls(): void
    {
        if (! $this->store->isEnabled()) {
            return;
        }

        foreach (DB::table('products')->whereNotNull('image_path')->get(['id', 'image_path']) as $product) {
            $url = $this->files->publicUrl($product->image_path);
            if ($url !== null && $url !== $product->image_path) {
                $this->store->setField('products', (string) $product->id, 'image_path', $url);
            }
        }

        foreach (DB::table('users')->whereNotNull('profile_photo_path')->get(['id', 'profile_photo_path']) as $user) {
            $url = $this->files->publicUrl($user->profile_photo_path);
            if ($url !== null && $url !== $user->profile_photo_path) {
                $this->store->setField('users', (string) $user->id, 'profile_photo_path', $url);
            }
        }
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
                    if ($table === 'users' && $this->hashPlaintextPassword($row)) {
                        DB::table('users')->where('id', $row['id'])->update(['password' => $row['password']]);
                    }
                    $this->store->set($table, (string) $row['id'], $this->withPublicImageUrls($table, $row));
                }
            }
            $this->store->set('_app_meta', 'sqliteMirrorInitialized', ['initialized_at' => now()->toIso8601String()]);

            return 'Initialized Firestore from the existing relational database.';
        }

        $rowsByTable = [];
        foreach (self::TABLES as $table) {
            $rowsByTable[$table] = $this->store->all($table);
            if ($table === 'users') {
                foreach ($rowsByTable[$table] as &$row) {
                    if ($this->hashPlaintextPassword($row) && isset($row['id'])) {
                        // Upgrade old plaintext credentials in place so neither SQLite nor logs retain them.
                        $this->store->set('users', (string) $row['id'], $row);
                    }
                }
                unset($row);
            }
        }

        DB::transaction(function () use ($rowsByTable): void {
            foreach (self::DELETE_ORDER as $table) DB::table($table)->delete();

            foreach (self::TABLES as $table) {
                $columns = array_flip(Schema::getColumnListing($table));
                $groups = [];

                foreach ($rowsByTable[$table] as $row) {
                    $row = array_intersect_key($row, $columns);
                    ksort($row);
                    $signature = implode("\0", array_keys($row));
                    $groups[$signature][] = $row;
                }

                foreach ($groups as $rows) {
                    foreach (array_chunk($rows, 250) as $chunk) {
                        try {
                            DB::table($table)->insertOrIgnore($chunk);
                        } catch (QueryException) {
                            // QueryException includes bound values, so do not log or chain it here.
                            throw new RuntimeException('Firestore restore failed for collection '.$table.'; SQL row values were redacted.');
                        }
                    }
                }
            }
        });

        return 'Restored relational query cache from Firestore.';
    }

    private function hashPlaintextPassword(array &$row): bool
    {
        $password = $row['password'] ?? null;
        if (! is_string($password) || $password === '' || password_get_info($password)['algo'] !== null) {
            return false;
        }

        $row['password'] = Hash::make($password);

        return true;
    }

    private function withPublicImageUrls(string $table, array $row): array
    {
        $field = match ($table) {
            'products' => 'image_path',
            'users' => 'profile_photo_path',
            default => null,
        };

        if ($field !== null && ! empty($row[$field])) {
            $row[$field] = $this->files->publicUrl((string) $row[$field]) ?? $row[$field];
        }

        return $row;
    }
}
