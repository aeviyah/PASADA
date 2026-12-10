<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrolleyPhoto extends Model
{
    protected $fillable = ['trolley_id', 'uploaded_by', 'path', 'mime_type', 'size_bytes', 'is_approved'];

    protected $casts = ['is_approved' => 'boolean', 'size_bytes' => 'integer'];

    public function trolley(): BelongsTo { return $this->belongsTo(Trolley::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
