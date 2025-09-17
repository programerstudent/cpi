<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subkriteria extends Model
{
    protected $fillable = ['kriteria_id','nama', 'bobot'];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class , 'kriteria_id');
    }

}

