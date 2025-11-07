<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarouselHero extends Model
{
    protected $table = 'carouselhero';

    protected $fillable = [
        'title',
        'description',
        'image'
    ];
}
