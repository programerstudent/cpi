<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = ['kode', 'nama', 'bobot' , 'sifat'];

    public function subkriterias()
    {
        return $this->hasMany(Subkriteria::class , 'kriteria_id');
    }

     public function getSifatLabelAttribute()
    {
        return $this->sifat == 1 ? 'positif' : 'negatif';
    }
}
