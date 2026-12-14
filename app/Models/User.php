<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'address', 'profile_photo_path', 'firebase_uid',
        'delivery_id_document_path', 'delivery_license_document_path',
        'delivery_requirements_status', 'delivery_requirements_note',
        'delivery_latitude', 'delivery_longitude', 'delivery_location_updated_at',
    ];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', 'password' => 'hashed', 'last_seen_at' => 'datetime',
            'delivery_location_updated_at' => 'datetime',
        ];
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at?->greaterThan(now()->subMinutes(5)) ?? false;
    }

    public function products() { return $this->hasMany(Product::class, 'seller_id'); }
    public function orders() { return $this->hasMany(Order::class, 'buyer_id'); }
    public function comments() { return $this->hasMany(ProductComment::class); }
    public function deliveryOrders() { return $this->hasMany(Order::class, 'delivery_user_id'); }
}
