<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $fillable = [
        'murid_id',
        'kategori_id',
        'isi_aspirasi',
        'lokasi',
        'status',
        'feedback'
    ];

    public function murid(){
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function kategori(){
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
