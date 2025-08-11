<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAdmin extends Model
{
    protected $table = 'log_admin';

    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'aksi',
        'waktu',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
