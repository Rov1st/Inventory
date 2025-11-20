<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $table = 'detail_pinjam';
    protected $fillable = ['id_pinjam', 'id_barang', 'qty', 'kategori'];
    public $timestamps = false;
}

