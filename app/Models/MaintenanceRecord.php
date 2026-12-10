<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = ['trolley_id', 'description', 'scheduled_on', 'completed_on', 'cost'];

    protected $casts = [
        'scheduled_on' => 'date',
        'completed_on' => 'date',
        'cost' => 'decimal:2',
    ];

    public function trolley()
    {
        return $this->belongsTo(Trolley::class)->withTrashed();
    }
}
