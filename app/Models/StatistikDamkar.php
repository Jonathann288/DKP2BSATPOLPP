<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistikDamkar extends Model
{
    use HasFactory;

    protected $table = 'statistik_damkar';

    protected $fillable = [
        'damkar_id',
        'tahun',
        'jumlah_kebakaran',
        'penyelamatan_hewan',
        'kecelakaan_lalu_lintas',
        'evakuasi_bencana',
        'pelatihan_pencegahan',
        'lainnya',
    ];

    public function damkar()
    {
        return $this->belongsTo(Damkar::class);
    }
}
