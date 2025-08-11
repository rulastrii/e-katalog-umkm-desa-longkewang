<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['nama', 'posisi', 'foto', 'facebook', 'twitter', 'linkedin'];
}
