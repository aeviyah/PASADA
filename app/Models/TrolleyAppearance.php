<?php

namespace App\Models;

use App\Enums\AppearanceStatus;
use Illuminate\Database\Eloquent\Model;

class TrolleyAppearance extends Model
{
    protected $fillable = ['trolley_id', 'version', 'config', 'status', 'submitted_by', 'reviewed_by', 'reason', 'reviewed_at'];

    protected $casts = [
        'config' => 'array',
        'status' => AppearanceStatus::class,
        'reviewed_at' => 'datetime',
    ];

    public static function defaults(): array
    {
        return \App\Services\AppearanceService::DEFAULTS;
    }

    public static function options(): array
    {
        return \App\Services\AppearanceService::OPTIONS;
    }

    public function trolley()
    {
        return $this->belongsTo(Trolley::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
