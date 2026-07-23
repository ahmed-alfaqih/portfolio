<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'short_description',
        'overview',
        'problem_statement',
        'solution',
        'key_features',
        'technologies',
        'database_design',
        'architecture',
        'challenges',
        'lessons_learned',
        'image_path',
        'github_url',
        'live_demo_url',
        'video_url',
        'featured',
    ];

    protected $casts = [
        'key_features' => 'array',
        'technologies' => 'array',
        'featured' => 'boolean',
    ];

    public function galleryImages(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order', 'asc');
    }
}
