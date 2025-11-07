<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenPublik extends Model
{
    use HasFactory;
    protected $table = "dokumenpublik";
    protected $fillable = [
        'nama_file',
        'tahun',
        'kategori',
        'tanggal',
        'file_path',
    ];
}
