<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    protected $table = 'profil_desa';

    public $timestamps = false;

    protected $fillable = [
        'nama_desa',
        'kepala_desa',
        'deskripsi',
        'foto_desa',
        'updated_at',
    ];
}
