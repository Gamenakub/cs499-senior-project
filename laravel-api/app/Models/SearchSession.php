<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchSession extends Model
{
    protected $fillable = [
        'user_id',
        'query',
        'narrower_topics',
        'broader_topics'
    ];

    protected $casts = [
        'narrower_topics' => 'array',
        'broader_topics' => 'array',
    ];

    public function results()
    {
        return $this->hasMany(SearchResult::class);
    }
}
