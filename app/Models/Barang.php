<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'barang';
    protected $fillable = ['id', 'nama_barang', 'stok', 'min_stok', 'status', 'keterangan', 'gambar', 'kategori'];
    public function detailPeminjaman()
    {
        return $this->hasMany(Detail::class, 'id_barang', 'id');
    }
}
