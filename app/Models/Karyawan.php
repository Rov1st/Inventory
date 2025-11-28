<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $primaryKey = 'id_krywn';
    protected $table = 'Karyawan';
    protected $fillable = ['id_karyawan', 'nama_karyawan', 'kode_kancab', 'jabatan', 'status_karyawan', 'posisi', 'foto_karyawan', 'password', 'tgl_entry', 'role '];
        public function peminjaman()
    {
        return $this->hasMany(Pinjam::class, 'id_peminjam', 'id_krywn');
    }
}
