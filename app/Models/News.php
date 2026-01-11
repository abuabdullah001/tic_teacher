<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title_en', 'title_it', 'description_en', 'description_it', 'image', 'publish_date', 'status'
    ];
}
