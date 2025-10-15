<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $nama
 * @property string $nis
 * @property string $alamat
 * @property string $tanggal_lahir
 * @property int $kelas_id
 */
class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'nis',
        'alamat',
        'tanggal_lahir',
        'kelas_id',
    ];

    public function kelas()
    {
        return $this->belongsTo(\App\Models\Kelas::class, 'kelas_id');
    }
}
