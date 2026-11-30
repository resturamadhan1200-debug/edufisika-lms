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
        'shelf',
        'type',
        'category',
        'grade_level',
        'summary',
        'cp',
        'tp',
        'pretest_questions',
        'posttest_questions',
        'formula_highlight',
        'video_url',
        'phet_url',
        'file_path',
        'duration_minutes',
        'order',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'pretest_questions' => 'array',
        'posttest_questions' => 'array',
        'is_published' => 'boolean',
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
