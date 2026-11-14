<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncState extends Model
{
    protected $fillable = [
        'source_name',
        'last_synced_at',
        'last_cursor',
        'status',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
    ];
}
