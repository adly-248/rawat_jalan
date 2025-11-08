<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';
    protected $primaryKey = 'id_pasien';

    protected $fillable = [
        'user_id',
        'nama_pasien',
        'no_ktp',
        'alamat',
        'no_telp',
        'tanggal_lahir',
        'jenis_kelamin',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Kunjungan
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'id_pasien', 'id_pasien');
    }
}
