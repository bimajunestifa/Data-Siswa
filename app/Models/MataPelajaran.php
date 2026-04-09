<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';
    
    protected $fillable = [
        'user_id',
        'nama_pelajaran',
        'nama_guru',
        'jurusan_id',
        'jam_pelajaran',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswas()
    {
        return $this->belongsToMany(\App\Models\Siswa::class, 'mata_pelajaran_siswa')->withTimestamps();
    }
}
