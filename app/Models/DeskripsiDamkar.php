<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeskripsiDamkar extends Model
{
    protected $table = 'deskripsidamkar';

    protected $fillable = [
        'title',
        'description',
        'image_carousel',
    ];
}