<?php

namespace App\Services;

use App\Exceptions\FirebaseUnavailableException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebaseGoogleAccessToken
{
    public function forScope(string $scope): string
    {
        $cacheKey = 'firebase-google-token-'.sha1($scope);
        if ($token = Cache::get($cacheKey)) {
            return $token;
        }

        $credentialsPath = config('firebase.credentials');
        if (! is_string($credentialsPath) || ! is_file($credentialsPath) || ! is_readable($credentialsPath)) {
            throw new RuntimeException('Firebase service account secret is missing or unreadable.');
        }

        $credentials = json_decode((string) file_get_contents($credentialsPath), true);
        if (! is_array($credentials)
            || empty($credentials['client_email'])
            || empty($credentials['private_key'])
            || ($credentials['project_id'] ?? null) !== config('firebase.project_id')) {
            throw new RuntimeException('Firebase service account does not match the configured project.');
        }

        $now = time();
        $jwtHeader = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $jwtClaims = $this->base64UrlEncode(json_encode([
            'iss' => $credentials['client_email'],
            'scope' => $scope,
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ], JSON_THROW_ON_ERROR));
        $unsignedToken = $jwtHeader.'.'.$jwtClaims;
        $privateKey = openssl_pkey_get_private($credentials['private_key']);
        if (! $privateKey || ! openssl_sign($unsignedToken, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Could not sign a Firebase service account assertion.');
        }

        $assertion = $unsignedToken.'.'.$this->base64UrlEncode($signature);
        $response = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $assertion,
        ]);

        if (! $response->successful() || ! is_string($response->json('access_token'))) {
            throw new FirebaseUnavailableException('Google rejected the Firebase service account assertion.');
        }

        $token = $response->json('access_token');
        Cache::put($cacheKey, $token, now()->addSeconds(max(60, (int) $response->json('expires_in', 3600) - 60)));

        return $token;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
