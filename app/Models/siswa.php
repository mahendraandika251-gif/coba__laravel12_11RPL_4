<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $table='siswa';


    // berfungsi untuk field yang boleh isi atau digunakan oleh pengguna atau user
    protected $fillable = [
        'nama_siswa',
        'kelas_siswa',
        'alamat_siswa'
    ];

     // berfungsi untuk field yang tidak boleh isi atau digunakan oleh pengguna atau user

    protected $guarded = ['id_siswa'];
    protected $primarykey = 'id_siswa';
    public $timestamps = true;
    


    // relasi -> artinya
    // hasMany -> 1 data punya banyak data dari tabel lain/anak 
    // belongsTo -> banyak data dari tabel lain/anak, tapi hanya satu dari tabel induk
    // hasOne -> 1 ke 1
    // belongsToMany -> banyak ke banyak


// membuat relasi dengan tabel nilai
    public function nilai(){
        return $this->hasMany(Nilai::class, 'id_siswa', 'id_siswa');
    }
}
