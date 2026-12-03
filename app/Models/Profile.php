<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'nama',
        'panggilan',
        'tagline_home',
        'profil_singkat',
        'riwayat_pendidikan',
        'whatsapp',
        'email',
        'foto',
    ];
}
