<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'barang';

    protected $fillable = [
        'id',
        'nama_barang',
        'stok',
        'min_stok',
        'status',
        'jns_barang',
        'keterangan',
        'kategori',
        'gambar'
    ];

    public function detailPeminjaman()
    {
        return $this->hasMany(Detail::class, 'id_barang', 'id');
    }

    /**
     * Update status barang otomatis berdasarkan stok dan min_stok
     */
    public function updateStatusOtomatis()
    {
        if ($this->stok == 0) {
            $this->status = 'Habis';
        } elseif ($this->stok <= $this->min_stok) {
            $this->status = 'Hampir Habis';
        } else {
            $this->status = 'Tersedia';
        }

        $this->saveQuietly();
    }

    /**
     * Override save() → update status setiap kali model disimpan
     */
    public function save(array $options = [])
    {
        if ($this->stok == 0) {
            $this->status = 'Habis';
        } elseif ($this->stok <= $this->min_stok) {
            $this->status = 'Hampir Habis';
        } else {
            $this->status = 'Tersedia';
        }

        return parent::save($options);
    }
}
