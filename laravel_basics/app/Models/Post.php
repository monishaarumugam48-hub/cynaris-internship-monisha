<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'body', 'author', 'status', 'views'];

    /** One post has many comments */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** Reusable query: Post::published()->get() */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
