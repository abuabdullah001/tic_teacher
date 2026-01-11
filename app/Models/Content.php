<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'title_en',
        'title_it',
        'description_en',
        'description_it',
        'image',
        'status'
    ];
}
