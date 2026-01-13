<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',       // ID user yang membuat booking
        'schedule_id',   // wajib ada
        'nama',          // nama user
        'email',         // email user
        'no_hp',         // nomor hp
        'kelas',         // nama kelas
        'tanggal',       // tanggal jadwal
        'jam',           // jam jadwal
        'status',        // pending / diterima / ditolak
        'catatan',       // opsional
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
