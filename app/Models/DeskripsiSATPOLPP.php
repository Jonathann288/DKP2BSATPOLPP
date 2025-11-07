<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeskripsiSATPOLPP extends Model
{

    protected $table = 'deskripsisatpolpp';
    protected $fillable = [
        'title',
        'description',
        'image_carousel',
    ];
}
