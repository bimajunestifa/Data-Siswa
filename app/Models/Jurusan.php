<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_jurusan',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
