<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $table = 'detail_pinjam';
    protected $fillable = ['id_pinjam', 'id_barang', 'qty', 'kategori'];
    public $timestamps = false;

     public function pinjam()
    {
        return $this->belongsTo(Pinjam::class, 'id_pinjam');
    }

    // Setiap detail berhubungan dengan 1 barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}

