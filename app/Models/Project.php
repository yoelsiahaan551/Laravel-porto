<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'category',
        'badge',
        'description',
        'challenge',
        'solution',
        'image',
        'preview_type',
        'metrics',
        'tech_stack',
        'live_url',
        'secondary_url',
        'featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'metrics' => 'array',
            'tech_stack' => 'array',
            'featured' => 'boolean',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('featured');
    }

    public function scopeRoblox(Builder $query): Builder
    {
        return $query->where('category', 'roblox');
    }

    public function scopeWeb(Builder $query): Builder
    {
        return $query->where('category', 'web');
    }
}
