<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    // Activity history para sa admin logs.
    protected $fillable = ['user_id', 'action', 'details', 'ip_address'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
}
