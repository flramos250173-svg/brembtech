<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\NeocitiesStorage;
use Illuminate\Http\Request;

class NeocitiesFileController extends Controller
{
    public function showPublic(Request $request, NeocitiesStorage $files)
    {
        $path = $request->validate(['path' => ['required', 'string', 'max:500']])['path'];
        abort_unless($files->isPublicPath($path), 404);

        return response($files->readPublic($path))
            ->header('Content-Type', $files->mimeType($path))
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'public, max-age=3600')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    public function show(Request $request, NeocitiesStorage $files)
    {
        $path = $request->validate(['path' => ['required', 'string', 'max:500']])['path'];
        $user = $request->user();
        $allowed = false;

        if (str_starts_with($path, 'private/payment-proofs/')) {
            $order = Order::where('payment_proof', $path)
                ->orWhereHas('payment', fn ($query) => $query->where('proof_path', $path))
                ->first();
            $allowed = $order && ($user->role === 'admin'
                || (int) $order->buyer_id === (int) $user->id
                || $order->items()->where('seller_id', $user->id)->exists());
        } elseif (str_starts_with($path, 'private/delivery-proofs/')) {
            $order = Order::where('delivery_proof_path', $path)->first();
            $allowed = $order && ($user->role === 'admin'
                || (int) $order->buyer_id === (int) $user->id
                || (int) $order->delivery_user_id === (int) $user->id
                || $order->items()->where('seller_id', $user->id)->exists());
        } elseif (str_starts_with($path, 'private/delivery-requirements/')) {
            $managedUser = User::where('delivery_id_document_path', $path)
                ->orWhere('delivery_license_document_path', $path)->first();
            $allowed = $managedUser && ($user->role === 'admin' || (int) $managedUser->id === (int) $user->id);
        }

        abort_unless($allowed, 404);

        return response($files->read($path))
            ->header('Content-Type', $files->mimeType($path))
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Content-Type-Options', 'nosniff');
    }
}
