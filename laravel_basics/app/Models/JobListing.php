<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    use HasFactory;

    public const TYPES = ['full-time', 'part-time', 'internship', 'remote'];

    protected $fillable = [
        'user_id', 'title', 'company', 'location', 'type',
        'salary_range', 'description', 'status',
    ];

    /** The employer who posted the job */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Applications received */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /** JobListing::open()->get() */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }

    /** Search and filters used by the web page and the API */
    public function scopeFilterBy(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', "%{$term}%")
                          ->orWhere('company', 'like', "%{$term}%");
                });
            })
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['location'] ?? null, fn ($query, $place) => $query->where('location', 'like', "%{$place}%"));
    }
}