<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilBadan extends Model
{
    protected $table = 'profilbadan';

    protected $fillable = [
        'description',
        'visi',
        'misi'
    ];
}
