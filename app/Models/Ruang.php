<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $fillable = ['kode', 'nama'];

    public function permintaans()
    {
        return $this->hasMany(Permintaan::class, 'ruang_id');
    }
}