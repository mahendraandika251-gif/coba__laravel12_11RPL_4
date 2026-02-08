<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nila';
    protected $primaryKey = 'id_nilai'; // ← K besar
    public $timestamps = true;
    protected $guarded = ['id_nilai'];

    // membuat relasi ke tabel siswa
    public function siswa(){
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
