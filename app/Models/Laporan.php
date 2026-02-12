<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $guarded = ['id_laporan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id_buku');
    }

    public function getTypeLabelAttribute() {
        return match($this->type) {
            0 => 'Rusak',
            1 => 'Hilang',
            default => 'Tidak Diketahui'
        };
    }
}
