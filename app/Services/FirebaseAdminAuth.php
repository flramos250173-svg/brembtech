<?php

namespace App\Services;

use App\Exceptions\FirebaseUnavailableException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebaseAdminAuth
{
    private const SCOPE = 'https://www.googleapis.com/auth/identitytoolkit';

    public function __construct(private FirebaseGoogleAccessToken $tokens) {}

    public function upsertPasswordAccount(string $email, string $password, string $name): void
    {
        $this->enableEmailPasswordProvider();
        $project = rawurlencode(config('firebase.project_id'));
        $apiKey = rawurlencode(config('firebase.web.apiKey'));
        $base = 'https://identitytoolkit.googleapis.com/v1/projects/'.$project.'/accounts';
        $body = ['email' => $email, 'password' => $password, 'displayName' => $name, 'emailVerified' => true];
        $response = $this->request()->post($base.'?key='.$apiKey, $body);

        if ($response->successful()) return;

        if (! str_contains((string) $response->json('error.message'), 'EMAIL_EXISTS')) {
            throw new RuntimeException('Firebase rejected the administrator account setup with HTTP '.$response->status().'.');
        }

        $lookup = $this->request()->post($base.':lookup?key='.$apiKey, ['email' => [$email]]);
        $localId = $lookup->json('users.0.localId');
        if (! $lookup->successful() || ! is_string($localId) || $localId === '') {
            throw new RuntimeException('Firebase could not find the existing administrator account.');
        }

        $updated = $this->request()->post($base.':update?key='.$apiKey, [
            'localId' => $localId,
            'password' => $password,
            'displayName' => $name,
            'emailVerified' => true,
        ]);
        if (! $updated->successful()) {
            throw new RuntimeException('Firebase could not update the administrator password with HTTP '.$updated->status().'.');
        }
    }

    public function updatePassword(string $firebaseUid, string $password): void
    {
        $project = rawurlencode(config('firebase.project_id'));
        $apiKey = rawurlencode(config('firebase.web.apiKey'));
        $url = 'https://identitytoolkit.googleapis.com/v1/projects/'.$project.'/accounts:update?key='.$apiKey;
        $response = $this->request()->post($url, [
            'localId' => $firebaseUid,
            'password' => $password,
        ]);

        if (! $response->successful()) {
            throw new FirebaseUnavailableException('Firebase could not update the user password with HTTP '.$response->status().'.');
        }
    }

    private function enableEmailPasswordProvider(): void
    {
        $project = rawurlencode(config('firebase.project_id'));
        $url = 'https://identitytoolkit.googleapis.com/admin/v2/projects/'.$project.'/config'
            .'?updateMask=signIn.email.enabled%2CsignIn.email.passwordRequired';
        $response = $this->request()->patch($url, [
            'signIn' => ['email' => ['enabled' => true, 'passwordRequired' => true]],
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Firebase could not enable email/password sign-in with HTTP '.$response->status().'.');
        }
    }

    public function enableGoogleProviderIfConfigured(): bool
    {
        $project = rawurlencode(config('firebase.project_id'));
        $url = 'https://identitytoolkit.googleapis.com/admin/v2/projects/'.$project.'/defaultSupportedIdpConfigs/google.com';
        $existing = $this->request()->get($url);
        if ($existing->status() === 404) return false;
        if (! $existing->successful()) {
            throw new RuntimeException('Firebase Google provider status could not be read with HTTP '.$existing->status().'.');
        }

        $updated = $this->request()->patch($url.'?updateMask=enabled', ['enabled' => true]);
        if (! $updated->successful()) {
            throw new RuntimeException('Firebase Google provider could not be enabled with HTTP '.$updated->status().'.');
        }

        return true;
    }

    private function request()
    {
        return Http::withToken($this->tokens->forScope(self::SCOPE))
            ->acceptJson()->asJson()->timeout(20);
    }
}
