<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    // Nama tabel (optional kalau sudah default 'abouts')
    protected $table = 'abouts';

    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = [
        'title',
        'description',
        'image',
        'email',
        'phone',
        'address',
    ];
}
