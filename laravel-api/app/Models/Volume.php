<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Volume extends Model
{
    protected $fillable = [
        'journal_id',
        'volume',
        'issue',
        'year',
    ];

    protected $casts = [
        'volume' => 'integer',
        'issue'  => 'integer',
        'year'   => 'integer',
    ];

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function getLabelAttribute(): string
    {
        return "Vol. {$this->volume} No. {$this->issue}";
    }
}
