<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'journal_api_id',
        'journal_id',
        'volume_id',
        'title',
        'abstract',
        'authors',
        'keywords',
        'language',
        'article_url',
        'full_paper_url',
        'published_at',
        'sync_status',
        'status',
    ];

    protected $casts = [
        'authors' => 'array',
        'keywords' => 'array',
        'published_at' => 'date',
        'status' => ArticleStatus::class
    ];

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function volume(): BelongsTo
    {
        return $this->belongsTo(Volume::class);
    }
}
