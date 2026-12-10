<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatFaqEntry extends Model
{
    protected $fillable = ['title', 'keywords', 'audience', 'body', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];
}
