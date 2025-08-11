<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkm';

    public $timestamps = false;

    protected $fillable = [
        'nama_umkm',
        'pemilik',
        'deskripsi',
        'alamat',
        'no_wa',
        'email',
        'foto_logo',
        'created_at',
    ];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'umkm_id');
    }
}
