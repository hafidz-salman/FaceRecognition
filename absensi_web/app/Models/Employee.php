<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'division',
        'photo_path',
        'face_embedding',
    ];

    // Casting agar 'face_embedding' otomatis jadi Array saat diambil, 
    // dan jadi JSON saat disimpan.
    protected $casts = [
        'face_embedding' => 'array',
    ];

    // Relasi: Satu pegawai punya banyak data absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relasi: Satu pegawai bisa punya satu user account
    public function user()
    {
        return $this->hasOne(User::class);
    }
}