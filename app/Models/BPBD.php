<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BPBD extends Model
{
    protected $table = 'bpbd';
    protected $fillable = [
        'image',
        'title',
        'description_image',
        'date'
    ];
}
