<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bot extends Model
{
    protected $fillable = ['public_key', 'url', 'name', 'theme_color', 'content'];
}
