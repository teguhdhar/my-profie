<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
     protected $fillable = [
        'title', 'description', 'image', 'category',
        'client', 'url', 'date', 'order', 'is_active'
    ];
}
