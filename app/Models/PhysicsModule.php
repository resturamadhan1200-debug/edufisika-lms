<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PhysicsModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'grade_level',
        'summary',
        'formula_highlight',
        'video_url',
        'file_path',
        'duration_minutes',
        'order',
        'is_published',
        'created_by',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($module) {
            if (empty($module->slug)) {
                $module->slug = Str::slug($module->title) . '-' . Str::random(5);
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
