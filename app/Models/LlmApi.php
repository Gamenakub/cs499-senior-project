<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\LlmApiStatus;

class LlmApi extends Model
{
    protected $fillable = [
        'name',
        'model',
        'version',
        'api_key',
        'description',
        'prompt',
        'status',
    ];

    protected $casts = [
        'status' => LlmApiStatus::class,
    ];

    public function isActive(): bool
    {
        return $this->status === LlmApiStatus::ACTIVE;
    }
}
