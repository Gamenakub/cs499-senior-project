<?php

namespace App\Models;

use App\Enums\JournalApi\JournalApiStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalApi extends Model
{
    use HasFactory;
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
