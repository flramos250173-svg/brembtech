<?php

namespace App\Http\Controllers;

use App\Exceptions\FirebaseUnavailableException;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\FirebaseIdTokenVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class FirebaseAuthController extends Controller
{
    public function session(Request $request, FirebaseIdTokenVerifier $verifier): JsonResponse
    {
        $data = $request->validate(['id_token' => ['required', 'string', 'max:10000']]);
        $claims = $this->verify($verifier, $data['id_token']);

        if ($claims instanceof JsonResponse) {
            return $claims;
        }

        $user = $this->findOrCreateUser($claims);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        return $this->startSession($request, $user);
    }

    public function register(Request $request, FirebaseIdTokenVerifier $verifier): JsonResponse
    {
        $data = $request->validate([
            'id_token' => ['required', 'string', 'max:10000'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', Rule::in(['buyer', 'seller', 'delivery'])],
            'phone' => ['required_if:role,delivery', 'nullable', 'string', 'max:30'],
            'address' => ['required_if:role,delivery', 'nullable', 'string', 'max:2000'],
        ]);
        $claims = $this->verify($verifier, $data['id_token']);

        if ($claims instanceof JsonResponse) {
            return $claims;
        }

        if (strcasecmp($claims['email'], $data['email']) !== 0) {
            return response()->json(['message' => 'The verified Firebase email does not match the registration email.'], 422);
        }

        $user = User::withTrashed()->where('firebase_uid', $claims['sub'])->first();
        if (! $user) {
            $user = User::withTrashed()->where('email', $claims['email'])->first();
        }

        if ($user) {
            return response()->json(['message' => 'An account already exists for this email. Sign in to continue.'], 409);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $claims['email'],
            // Firebase verifies passwords; Laravel retains an unusable random hash.
            'password' => Hash::make(Str::random(64)),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'firebase_uid' => $claims['sub'],
            'email_verified_at' => ($claims['email_verified'] ?? false) ? now() : null,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'account_registered',
            'details' => 'New '.$user->role.' account registered with Firebase',
            'ip_address' => $request->ip(),
        ]);

        return $this->startSession($request, $user);
    }

    public function link(Request $request, FirebaseIdTokenVerifier $verifier): JsonResponse
    {
        $data = $request->validate(['id_token' => ['required', 'string', 'max:10000']]);
        $claims = $this->verify($verifier, $data['id_token']);
        if ($claims instanceof JsonResponse) return $claims;

        $user = $request->user();
        if (strcasecmp($user->email, $claims['email']) !== 0) {
            return response()->json(['message' => 'The Firebase email must match the signed-in account.'], 403);
        }
        if ($user->firebase_uid && $user->firebase_uid !== $claims['sub']) {
            return response()->json(['message' => 'This account is already linked to another Firebase identity.'], 409);
        }

        $user->forceFill([
            'firebase_uid' => $claims['sub'],
            'email_verified_at' => $user->email_verified_at ?? (($claims['email_verified'] ?? false) ? now() : null),
        ])->save();

        return $this->startSession($request, $user);
    }

    private function verify(FirebaseIdTokenVerifier $verifier, string $token): array|JsonResponse
    {
        try {
            return $verifier->verify($token);
        } catch (FirebaseUnavailableException $exception) {
            report($exception);

            return response()->json(['message' => 'Firebase is temporarily unavailable. Try again shortly.'], 503);
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            report($exception);

            return response()->json(['message' => 'Firebase is temporarily unavailable. Try again shortly.'], 503);
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json(['message' => 'Firebase sign-in could not be verified. Try again.'], 401);
        }
    }

    private function findOrCreateUser(array $claims): User|JsonResponse
    {
        $user = User::withTrashed()->where('firebase_uid', $claims['sub'])->first();

        if (! $user) {
            $user = User::withTrashed()->where('email', $claims['email'])->first();
        }

        if ($user && $user->firebase_uid && $user->firebase_uid !== $claims['sub']) {
            return response()->json(['message' => 'This account is linked to another Firebase identity.'], 409);
        }

        if ($user && ! $user->firebase_uid && ! ($claims['email_verified'] ?? false)) {
            return response()->json(['message' => 'Verify your email in Firebase before linking it to an existing account.'], 403);
        }

        if ($user?->trashed()) {
            return response()->json(['message' => 'This account is deactivated. Contact an administrator for help.'], 403);
        }

        if (! $user) {
            $user = User::create([
                'name' => $claims['name'] ?? Str::before($claims['email'], '@'),
                'email' => $claims['email'],
                'password' => Hash::make(Str::random(64)),
                'role' => 'buyer',
                'email_verified_at' => ($claims['email_verified'] ?? false) ? now() : null,
                'firebase_uid' => $claims['sub'],
            ]);
        } else {
            $user->forceFill([
                'firebase_uid' => $claims['sub'],
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        return $user;
    }

    private function startSession(Request $request, User $user): JsonResponse
    {
        Auth::login($user, true);
        $request->session()->regenerate();
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'details' => 'User signed in with Firebase',
            'ip_address' => $request->ip(),
        ]);

        $dashboard = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'seller' => route('seller.dashboard'),
            'delivery' => route('delivery.dashboard'),
            default => route('buyer.dashboard'),
        };

        return response()->json([
            'redirect' => $dashboard,
            'profile' => ['uid' => $user->firebase_uid, 'name' => $user->name, 'email' => $user->email],
        ]);
    }
}
