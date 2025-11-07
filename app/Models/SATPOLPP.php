<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SATPOLPP extends Model
{
    protected $table = 'satpolpp';
    protected $fillable = [
        'image',
        'title',
        'description_image',
        'date'
    ];
}
