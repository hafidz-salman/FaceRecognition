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

    // Hitung durasi kerja dalam menit
    public function getWorkDurationInMinutesAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return null;
        }
        return $this->check_in->diffInMinutes($this->check_out);
    }

    // Format durasi kerja (X jam Y menit)
    public function getWorkDurationFormattedAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return '-';
        }
        
        $minutes = $this->work_duration_in_minutes;
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        if ($hours > 0 && $mins > 0) {
            return "{$hours} jam {$mins} menit";
        } elseif ($hours > 0) {
            return "{$hours} jam";
        } else {
            return "{$mins} menit";
        }
    }
}