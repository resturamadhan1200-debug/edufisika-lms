<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'topic',
        'meet_url',
        'session_time',
        'duration_minutes',
        'attendance_code',
        'is_active',
        'attendees',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'attendees' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
