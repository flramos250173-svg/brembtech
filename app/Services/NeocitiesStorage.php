<?php

namespace App\Services;

use App\Exceptions\NeocitiesUnavailableException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class NeocitiesStorage
{
    private const PRIVATE_PREFIX = "BREMBCLOUD1";

    public function upload(UploadedFile $file, string $directory, bool $public = false): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        if ($directory === '' || str_contains($directory, '..')) {
            throw new RuntimeException('Invalid upload directory.');
        }

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $path = ($public ? '' : 'private/').$directory.'/'.Str::uuid().'.'.$extension;
        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Could not read the uploaded file.');
        }

        $payload = $public ? $contents : $this->encrypt($contents);
        $response = Http::withToken($this->apiKey())
            ->acceptJson()
            ->timeout(30)
            ->attach($path, $payload, basename($path))
            ->post('https://neocities.org/api/upload');

        if (! $response->successful() || $response->json('result') !== 'success') {
            throw new NeocitiesUnavailableException('Neocities upload failed with HTTP '.$response->status().'.');
        }

        return $path;
    }

    public function delete(string $path): void
    {
        if (! $this->isManagedPath($path)) {
            return;
        }

        if (! $this->exists($path)) {
            return;
        }

        $response = Http::withToken($this->apiKey())
            ->asForm()
            ->acceptJson()
            ->timeout(20)
            ->post('https://neocities.org/api/delete', ['filenames[]' => $path]);

        if (! $response->successful() || $response->json('result') !== 'success') {
            throw new NeocitiesUnavailableException('Neocities delete failed with HTTP '.$response->status().'.');
        }
    }

    public function exists(string $path): bool
    {
        $directory = dirname($path);
        $response = Http::withToken($this->apiKey())
            ->acceptJson()
            ->timeout(20)
            ->get('https://neocities.org/api/list', ['path' => $directory === '.' ? '/' : $directory]);

        if (! $response->successful() || $response->json('result') !== 'success') {
            throw new NeocitiesUnavailableException('Neocities file lookup failed with HTTP '.$response->status().'.');
        }

        return collect($response->json('files', []))->contains(fn (array $file) => ($file['path'] ?? null) === $path);
    }

    public function read(string $path): string
    {
        if (! str_starts_with($path, 'private/')) {
            throw new RuntimeException('Only private Neocities files can be read through the application.');
        }

        $response = Http::withToken($this->apiKey())
            ->timeout(30)
            ->get('https://neocities.org/api/download', ['path' => $path]);

        if (! $response->successful()) {
            throw new NeocitiesUnavailableException('Neocities download failed with HTTP '.$response->status().'.');
        }

        return $this->decrypt($response->body());
    }

    public function mimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }

    public function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if ($this->isManagedPath($path) && ! str_starts_with($path, 'private/')) {
            return rtrim(config('services.neocities.site_url'), '/').'/'.implode('/', array_map('rawurlencode', explode('/', $path)));
        }

        return null;
    }

    private function encrypt(string $contents): string
    {
        $nonce = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt($contents, 'aes-256-gcm', $this->encryptionKey(), OPENSSL_RAW_DATA, $nonce, $tag);
        if ($ciphertext === false) {
            throw new RuntimeException('Could not encrypt the private upload.');
        }

        return self::PRIVATE_PREFIX.$nonce.$tag.$ciphertext;
    }

    private function decrypt(string $payload): string
    {
        $headerLength = strlen(self::PRIVATE_PREFIX) + 12 + 16;
        if (! str_starts_with($payload, self::PRIVATE_PREFIX) || strlen($payload) < $headerLength) {
            throw new RuntimeException('The private Neocities file has an invalid encrypted format.');
        }

        $offset = strlen(self::PRIVATE_PREFIX);
        $nonce = substr($payload, $offset, 12);
        $tag = substr($payload, $offset + 12, 16);
        $ciphertext = substr($payload, $headerLength);
        $contents = openssl_decrypt($ciphertext, 'aes-256-gcm', $this->encryptionKey(), OPENSSL_RAW_DATA, $nonce, $tag);
        if ($contents === false) {
            throw new RuntimeException('Could not decrypt the private Neocities file. Check that APP_KEY has not changed.');
        }

        return $contents;
    }

    private function encryptionKey(): string
    {
        return hash('sha256', (string) config('app.key'), true);
    }

    private function apiKey(): string
    {
        $key = (string) config('services.neocities.api_key');
        if ($key === '') {
            throw new NeocitiesUnavailableException('NEOCITIES_API_KEY is not configured.');
        }

        return $key;
    }

    private function isManagedPath(string $path): bool
    {
        return str_starts_with($path, 'products/')
            || str_starts_with($path, 'profile-photos/')
            || str_starts_with($path, 'private/');
    }
}
