<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'kota',
        'no_telepon',
        'email',
        'nama_orang_tua',
        'no_hp_orang_tua',
        'jurusan_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'mata_pelajaran_siswa')->withTimestamps();
    }
}
