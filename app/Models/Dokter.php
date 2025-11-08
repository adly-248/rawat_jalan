<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'dokter';

    // Primary key
    protected $primaryKey = 'id_dokter';

    // Mengaktifkan timestamps (created_at & updated_at)
    public $timestamps = true;

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_dokter',
        'spesialisasi',
        'no_str',
        'alamat',
        'no_telp',
        'jenis_kelamin',
        'jadwal_praktek',
    ];

    // Relasi ke tabel kunjungan (1 dokter memiliki banyak kunjungan)
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_dokter', 'id_dokter');
    }
}
