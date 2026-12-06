<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = ['category_id', 'title', 'author', 'status', 'body'];

    /** Each article belongs to one category */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}