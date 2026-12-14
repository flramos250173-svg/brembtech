<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id', 'delivery_user_id', 'order_number', 'subtotal', 'shipping_fee', 'total',
        'status', 'shipping_address', 'payment_method', 'payment_status',
        'payment_reference', 'payment_proof', 'delivery_proof_path', 'payment_rejection_reason', 'buyer_note',
        'cancellation_status', 'cancellation_reason', 'cancellation_response',
        'cancellation_requested_at', 'cancellation_reviewed_at',
        'seller_rejection_reason',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2', 'shipping_fee' => 'decimal:2', 'total' => 'decimal:2',
        'cancellation_requested_at' => 'datetime', 'cancellation_reviewed_at' => 'datetime',
    ];

    public function buyer() { return $this->belongsTo(User::class, 'buyer_id')->withTrashed(); }
    public function deliveryUser() { return $this->belongsTo(User::class, 'delivery_user_id')->withTrashed(); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}
