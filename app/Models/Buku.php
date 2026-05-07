<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{protected $fillable = [
    'id_buku',
    'judul_buku',
    'penulis_buku',
    'penerbit'
];

public function pinjams()
{
    return $this->hasMany(Pinjam::class);
}
}
