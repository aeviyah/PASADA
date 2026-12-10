<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountDataRequest extends Model
{
    protected $fillable = ['user_id', 'request_type', 'details', 'status', 'handled_by', 'handled_at'];
    protected $casts = ['handled_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function handler(): BelongsTo { return $this->belongsTo(User::class, 'handled_by'); }
}
