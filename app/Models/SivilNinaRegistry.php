<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SivilNinaRegistry extends Model
{
    use HasFactory;

    protected $table = 'sivil_nina_registry';

    protected $fillable = [
        'nina', 'nim', 'nama_mahasiswa', 'perguruan_tinggi',
        'program_studi', 'jenjang', 'tanggal_lulus', 'status',
        'issued_at', 'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lulus' => 'date',
            'issued_at' => 'datetime',
            'synced_at' => 'datetime',
        ];
    }
}
