<?php

namespace App\Services;

use App\Exceptions\FirebaseUnavailableException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebaseIdTokenVerifier
{
    public function verify(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new RuntimeException('Invalid Firebase ID token.');
        }

        [$encodedHeader, $encodedClaims, $encodedSignature] = $parts;
        $header = $this->decodeJson($encodedHeader);
        $claims = $this->decodeJson($encodedClaims);
        $projectId = (string) config('firebase.project_id');

        if (($header['alg'] ?? null) !== 'RS256' || ! isset($header['kid'])) {
            throw new RuntimeException('Invalid Firebase ID token header.');
        }

        $certificates = Cache::remember('firebase-id-token-certificates', now()->addHours(1), function () {
            $response = Http::timeout(5)->get('https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com');
            if (! $response->successful()) {
                throw new FirebaseUnavailableException('Firebase token certificates are unavailable.');
            }

            return $response->json();
        });

        $certificate = $certificates[$header['kid']] ?? null;
        if (! is_string($certificate)) {
            Cache::forget('firebase-id-token-certificates');
            throw new RuntimeException('Unknown Firebase signing key.');
        }

        $publicKey = openssl_pkey_get_public($certificate);
        $signature = $this->base64UrlDecode($encodedSignature);
        $validSignature = $publicKey && $signature !== null
            && openssl_verify($encodedHeader.'.'.$encodedClaims, $signature, $publicKey, OPENSSL_ALGO_SHA256) === 1;

        if (! $validSignature) {
            throw new RuntimeException('Firebase ID token signature is invalid.');
        }

        $now = time();
        $email = $claims['email'] ?? null;
        $validClaims = ($claims['iss'] ?? null) === 'https://securetoken.google.com/'.$projectId
            && ($claims['aud'] ?? null) === $projectId
            && is_string($claims['sub'] ?? null)
            && $claims['sub'] !== ''
            && is_string($email)
            && filter_var($email, FILTER_VALIDATE_EMAIL)
            && (int) ($claims['exp'] ?? 0) > $now
            && (int) ($claims['iat'] ?? 0) <= $now
            && (int) ($claims['auth_time'] ?? 0) <= $now;

        if (! $validClaims) {
            throw new RuntimeException('Firebase ID token claims are invalid.');
        }

        return $claims;
    }

    private function decodeJson(string $encoded): array
    {
        $decoded = $this->base64UrlDecode($encoded);
        $value = $decoded === null ? null : json_decode($decoded, true);

        if (! is_array($value)) {
            throw new RuntimeException('Invalid Firebase ID token payload.');
        }

        return $value;
    }

    private function base64UrlDecode(string $encoded): ?string
    {
        $decoded = base64_decode(strtr($encoded, '-_', '+/').str_repeat('=', (4 - strlen($encoded) % 4) % 4), true);

        return $decoded === false ? null : $decoded;
    }
}
