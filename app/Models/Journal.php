<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journal extends Model
{
    protected $fillable = [
        'name',
        'issn',
    ];


    /**
     * Relationships
     */
    public function articles():HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function volumes(): HasMany
    {
        return $this->hasMany(Volume::class);
    }
}
