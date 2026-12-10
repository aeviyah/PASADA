<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['trip_id', 'from_status', 'to_status', 'changed_by', 'note'];
}
