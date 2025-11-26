<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangHilang extends Model
{
    protected $table = 'barang_hilang';
    protected $fillable = ['id_pinjam', 'id_barang', 'id_peminjam', 'jumlah', 'keterangan', 'status'];
    public $timestamps = false;
    public function pinjam()
    {
        return $this->belongsTo(Pinjam::class, 'id_pinjam', 'id');
    }
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_peminjam', 'id_krywn');
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }
}
