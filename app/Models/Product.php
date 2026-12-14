<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['seller_id','name','model','specs','description','price','stock','image_path','category','is_active'];
    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean'];

    public function seller() { return $this->belongsTo(User::class, 'seller_id')->withTrashed(); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function comments() { return $this->hasMany(ProductComment::class)->with('user')->latest(); }
}
