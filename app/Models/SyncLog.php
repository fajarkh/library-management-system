<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = [
        'source_name',
        'sync_type',
        'started_at',
        'finished_at',
        'total_received',
        'total_created',
        'total_updated',
        'total_failed',
        'status',
        'error_message',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
