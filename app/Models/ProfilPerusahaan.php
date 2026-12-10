<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_usaha', 'tagline', 'tentang', 'alamat',
        'telepon', 'email', 'jam_buka', 'logo',
    ];
}
