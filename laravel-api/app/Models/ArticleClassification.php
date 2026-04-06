<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleClassification extends Model
{
    protected $fillable = ['article_id', 'journal_id', 'status'];
}
