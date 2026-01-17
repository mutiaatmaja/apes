<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $fillable = [
        'nisn',
        'nama_murid',
        'kelas'
    ];

    public function semuaaspirasi(){
        return $this->hasMany(Aspirasi::class, 'murid_id');
    }
}
