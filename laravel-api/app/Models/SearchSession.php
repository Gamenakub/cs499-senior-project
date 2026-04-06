<?php

namespace App\Models;

use App\Enums\SearchType;
use Illuminate\Database\Eloquent\Model;

class SearchSession extends Model
{
    protected $fillable = [
        'user_id',
        'query',
        'payload',
        'narrower_topics',
        'broader_topics',
        'status'
    ];

    protected $casts = [
        'payload' => 'array',
        'narrower_topics' => 'array',
        'broader_topics' => 'array',
    ];

    public function results()
    {
        return $this->hasMany(SearchResult::class);
    }
}
