<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'check_in',
        'check_out',
        'photo_in',
        'photo_out',
        'latitude',
        'longitude',
    ];

    // Casting agar jam otomatis jadi objek Carbon (Date/Time)
    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    // Relasi: Data absensi ini milik satu pegawai
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}