<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchSession extends Model
{
    protected $fillable = [
        'user_id',
        'query'
    ];

    public function results()
    {
        return $this->hasMany(SearchResult::class);
    }
}
