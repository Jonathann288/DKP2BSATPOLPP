<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeskripsiBPBD extends Model
{
    protected $table = 'deskripsibpbd';
    protected $fillable = [
        'title',
        'description',
        'image_carousel',
    ];
}
