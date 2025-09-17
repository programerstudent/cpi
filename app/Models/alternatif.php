<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $fillable = [
        'kode',
        'nama'
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class , 'kriteria_id');
    }
}
