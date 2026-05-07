<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
   protected $fillable = [
    'id_anggota',
    'nama_anggota',
    'jurusan',
    'tanggal_lahir'
];

public function pinjams()
{
    return $this->hasMany(Pinjam::class);
}
}