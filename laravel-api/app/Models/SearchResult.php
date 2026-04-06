<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchResult extends Model
{
    protected $fillable = [
        'search_session_id',
        'article_id',
        'score',
        'rank'
    ];

    public function session()
    {
        return $this->belongsTo(SearchSession::class);
    }
}
