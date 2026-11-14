<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LibraryMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_person_id',
        'source_system',
        'user_id',
        'member_code',
        'member_type',
        'name',
        'identity_number',
        'school_class_id',
        'class_name',
        'source_status',
        'membership_status',
        'source_updated_at',
        'synced_at',
    ];

    protected $casts = [
        'source_updated_at' => 'datetime',
        'synced_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class, 'member_id');
    }
}
