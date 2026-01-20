<?php

namespace App\Models;

use App\Enums\JournalApiStatus;
use Illuminate\Database\Eloquent\Model;

class JournalApi extends Model
{
    protected $fillable = [
        'name',
        'endpoint',
        'query_parameter',
        'description',
        'status',
        'sync_status',
    ];

    protected function casts(): array
    {
        return [
            'status' => JournalApiStatus::class
        ];
    }
}
