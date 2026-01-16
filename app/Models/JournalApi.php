<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalApi extends Model
{
    protected $fillable = [
        'api_name',
        'api_endpoint',
        'query_parameter',
        'description',
    ];
}
