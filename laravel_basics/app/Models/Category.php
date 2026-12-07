<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Only these fields can be mass-assigned (protects against mass assignment attacks)
    protected $fillable = ['name'];

    /** One category has many articles */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}