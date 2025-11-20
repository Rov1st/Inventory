<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'pinjam';
    protected $fillable = ['id', 'id_peminjam', 'tgl_pinjam', 'tgl_kembali', 'status', 'keterangan'];
    public function detailPeminjaman()
    {
        return $this->hasMany(Detail::class, 'id_pinjam', 'id');
    }
}
