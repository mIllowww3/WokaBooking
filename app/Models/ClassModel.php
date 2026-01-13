<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'class_models';

    protected $fillable = [
        'nama_kelas',
        'deskripsi',
        'level',
        'durasi',
        'durasi_bulanan',  
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_model_id');
    }
}
