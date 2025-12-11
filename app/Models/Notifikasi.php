<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $fillable = ['id_pinjam', 'id_peminjam', 'is_read', 'kategori'];
    public function peminjaman(){
        return $this->belongsTo(Pinjam::class, 'id_pinjam', 'id');
    }
    public function karyawan(){
        return $this->belongsTo(Karyawan::class, 'id_peminjam', 'id_krywn');
    }
}
