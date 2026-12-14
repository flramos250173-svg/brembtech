<?php

namespace App\Services;

use App\Exceptions\FirebaseUnavailableException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FirebaseStorage
{
    private const SCOPE = 'https://www.googleapis.com/auth/devstorage.read_write';

    public function __construct(private FirebaseGoogleAccessToken $tokens) {}

    public function upload(UploadedFile $file, string $directory, bool $public = false): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        if (! config('firebase.sync_enabled')) {
            $localPath = $file->storeAs($directory, Str::uuid().'.'.$extension, $public ? 'public' : 'local');
            if (! is_string($localPath) || $localPath === '') throw new RuntimeException('Could not save the uploaded file locally.');
            return $localPath;
        }

        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        $content = file_get_contents($file->getRealPath());
        if ($content === false) throw new RuntimeException('Could not read the uploaded file.');

        $this->uploadContents($path, $content, $file->getMimeType() ?: 'application/octet-stream', $public);

    }

    public function migrateLocalFiles(): int
    {
        if (! config('firebase.sync_enabled')) return 0;
        $migrated = 0;
        foreach (['public', 'local'] as $diskName) {
            $disk = Storage::disk($diskName);
            foreach ($disk->allFiles() as $path) {
                if ($this->exists($path)) continue;
                $this->uploadContents($path, $disk->get($path), $disk->mimeType($path) ?: 'application/octet-stream', $this->isPublicPath($path));
                $migrated++;
            }
        }

        return $migrated;
    }

    private function uploadContents(string $path, string $content, string $mimeType, bool $public): void
    {
        $bucket = rawurlencode(config('firebase.web.storageBucket'));
        $url = 'https://storage.googleapis.com/upload/storage/v1/b/'.$bucket.'/o?uploadType=media&name='.rawurlencode($path);

        $response = $this->request()->withBody($content, $mimeType)->post($url);
        if (! $response->successful()) throw new FirebaseUnavailableException('Firebase Storage upload failed with HTTP '.$response->status().'.');

        if ($public) {
            $metadata = $this->request()->patch($this->objectUrl($path), [
                'metadata' => ['firebaseStorageDownloadTokens' => $this->downloadToken($path)],
            ]);
            if (! $metadata->successful()) {
                $this->delete($path);
                throw new FirebaseUnavailableException('Could not configure the public Firebase Storage download URL.');
            }
        }

        return $path;
    }

    public function delete(string $path): void
    {
        if (! config('firebase.sync_enabled')) {
            Storage::disk($this->localDisk($path))->delete($path);
            return;
        }

        $response = $this->request()->delete($this->objectUrl($path));
        if (! $response->successful() && $response->status() !== 404) {
            throw new FirebaseUnavailableException('Firebase Storage delete failed with HTTP '.$response->status().'.');
        }
    }

    public function exists(string $path): bool
    {
        if (! config('firebase.sync_enabled')) {
            return Storage::disk($this->localDisk($path))->exists($path);
        }

        $response = $this->request()->get($this->objectUrl($path));
        if ($response->status() === 404) return false;
        if (! $response->successful()) throw new FirebaseUnavailableException('Firebase Storage lookup failed with HTTP '.$response->status().'.');
        return true;
    }

    public function read(string $path): string
    {
        if (! config('firebase.sync_enabled')) {
            return Storage::disk($this->localDisk($path))->get($path);
        }

        $url = 'https://storage.googleapis.com/download/storage/v1/b/'.rawurlencode(config('firebase.web.storageBucket'))
            .'/o/'.rawurlencode($path).'?alt=media';
        $response = $this->request()->get($url);
        if (! $response->successful()) throw new FirebaseUnavailableException('Firebase Storage download failed with HTTP '.$response->status().'.');
        return $response->body();
    }

    public function mimeType(string $path): string
    {
        if (! config('firebase.sync_enabled')) {
            return Storage::disk($this->localDisk($path))->mimeType($path) ?: 'application/octet-stream';
        }

        $response = $this->request()->get($this->objectUrl($path));
        if (! $response->successful()) throw new FirebaseUnavailableException('Firebase Storage metadata lookup failed with HTTP '.$response->status().'.');
        return $response->json('contentType') ?: 'application/octet-stream';
    }

    public function publicUrl(?string $path): ?string
    {
        if (! $path) return null;
        if (! config('firebase.sync_enabled')) return Storage::disk('public')->url($path);
        return 'https://firebasestorage.googleapis.com/v0/b/'.rawurlencode(config('firebase.web.storageBucket'))
            .'/o/'.rawurlencode($path).'?alt=media&token='.$this->downloadToken($path);
    }

    private function objectUrl(string $path): string
    {
        return 'https://storage.googleapis.com/storage/v1/b/'.rawurlencode(config('firebase.web.storageBucket'))
            .'/o/'.rawurlencode($path);
    }

    private function downloadToken(string $path): string
    {
        return hash('sha256', config('firebase.project_id').':'.$path);
    }

    private function isPublicPath(string $path): bool
    {
        return str_starts_with($path, 'products/') || str_starts_with($path, 'profile-photos/');
    }

    private function localDisk(string $path): string
    {
        return Storage::disk('public')->exists($path) ? 'public' : 'local';
    }

    private function request()
    {
        return Http::withToken($this->tokens->forScope(self::SCOPE))
            ->acceptJson()->asJson()->timeout(30);
    }
}
