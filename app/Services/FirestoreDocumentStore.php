<?php

namespace App\Services;

use App\Exceptions\FirebaseUnavailableException;
use Illuminate\Support\Facades\Http;

class FirestoreDocumentStore
{
    private const SCOPE = 'https://www.googleapis.com/auth/datastore';

    public function __construct(private FirebaseGoogleAccessToken $tokens) {}

    public function isEnabled(): bool
    {
        return (bool) config('firebase.sync_enabled');
    }

    public function get(string $collection, string $id): ?array
    {
        $response = $this->request()->get($this->documentUrl($collection, $id));
        if ($response->status() === 404) return null;
        if (! $response->successful()) throw new FirebaseUnavailableException('Firestore read failed with HTTP '.$response->status().'.');

        return $this->decodeDocument($response->json());
    }

    public function set(string $collection, string $id, array $data): void
    {
        $fields = $this->encodeMap($data);
        $response = $this->request()->patch($this->documentUrl($collection, $id), ['fields' => $fields]);
        if (! $response->successful()) throw new FirebaseUnavailableException('Firestore write failed with HTTP '.$response->status().'.');
    }

    public function setField(string $collection, string $id, string $field, mixed $value): void
    {
        $url = $this->documentUrl($collection, $id).'?updateMask.fieldPaths='.rawurlencode($field);
        $response = $this->request()->patch($url, ['fields' => [$field => $this->encodeValue($value)]]);
        if (! $response->successful()) throw new FirebaseUnavailableException('Firestore field update failed with HTTP '.$response->status().'.');
    }

    public function delete(string $collection, string $id): void
    {
        $response = $this->request()->delete($this->documentUrl($collection, $id));
        if (! $response->successful() && $response->status() !== 404) {
            throw new FirebaseUnavailableException('Firestore delete failed with HTTP '.$response->status().'.');
        }
    }

    public function all(string $collection): array
    {
        $documents = [];
        $url = $this->collectionUrl($collection).'?pageSize=1000';

        do {
            $response = $this->request()->get($url);
            if (! $response->successful()) throw new FirebaseUnavailableException('Firestore collection read failed with HTTP '.$response->status().'.');
            $body = $response->json();
            foreach ($body['documents'] ?? [] as $document) {
                $documents[] = $this->decodeDocument($document);
            }
            $token = $body['nextPageToken'] ?? null;
            $url = $token ? $this->collectionUrl($collection).'?pageSize=1000&pageToken='.rawurlencode($token) : '';
        } while ($url !== '');

        return $documents;
    }

    private function request()
    {
        return Http::withToken($this->tokens->forScope(self::SCOPE))
            ->acceptJson()->asJson()->timeout(20);
    }

    private function collectionUrl(string $collection): string
    {
        return 'https://firestore.googleapis.com/v1/projects/'.rawurlencode(config('firebase.project_id'))
            .'/databases/(default)/documents/'.rawurlencode($collection);
    }

    private function documentUrl(string $collection, string $id): string
    {
        return $this->collectionUrl($collection).'/'.rawurlencode($id);
    }

    private function encodeMap(array $values): array
    {
        $fields = [];
        foreach ($values as $key => $value) $fields[(string) $key] = $this->encodeValue($value);
        return $fields;
    }

    private function encodeValue(mixed $value): array
    {
        return match (true) {
            $value === null => ['nullValue' => null],
            is_bool($value) => ['booleanValue' => $value],
            is_int($value) => ['integerValue' => (string) $value],
            is_float($value) => ['doubleValue' => $value],
            is_array($value) && array_is_list($value) => ['arrayValue' => ['values' => array_map(fn ($item) => $this->encodeValue($item), $value)]],
            is_array($value) => ['mapValue' => ['fields' => $this->encodeMap($value)]],
            default => ['stringValue' => (string) $value],
        };
    }

    private function decodeDocument(array $document): array
    {
        $row = [];
        foreach ($document['fields'] ?? [] as $key => $value) $row[$key] = $this->decodeValue($value);
        return $row;
    }

    private function decodeValue(array $value): mixed
    {
        foreach ($value as $type => $content) {
            return match ($type) {
                'nullValue' => null,
                'booleanValue' => (bool) $content,
                'integerValue' => (int) $content,
                'doubleValue' => (float) $content,
                'stringValue', 'timestampValue', 'referenceValue', 'bytesValue' => (string) $content,
                'arrayValue' => array_map(fn ($item) => $this->decodeValue($item), $content['values'] ?? []),
                'mapValue' => $this->decodeDocument(['fields' => $content['fields'] ?? []]),
                default => null,
            };
        }
        return null;
    }
}
