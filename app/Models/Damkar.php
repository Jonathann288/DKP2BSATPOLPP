<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Damkar extends Model
{

    protected $table = 'damkar';
    protected $fillable = [
        'image',
        'title',
        'description_image',
        'date'
    ];

    public function statistik()
    {
        return $this->hasMany(StatistikDamkar::class);
    }

}
