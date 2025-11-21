<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'date',

        // Check In / Out
        'time_in',
        'photo_in',
        'lat_in',
        'lng_in',
        'time_out',
        'photo_out',
        'lat_out',
        'lng_out',

        // Lembur
        'lembur_in',
        'lembur_out',
        'lat_lembur_in',
        'lng_lembur_in',
        'lat_lembur_out',
        'lng_lembur_out',
        'photo_lembur_in',
        'photo_lembur_out',

        // Total jam
        'total_hours',
        'overtime_hours',
        'note',
    ];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
        'lembur_in' => 'datetime',
        'lembur_out' => 'datetime',
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
