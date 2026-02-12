<?php

namespace App\Models;

use App\Models\Buku;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';
    protected $primaryKey = 'id_denda';
    public $guarded = ['id_denda'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id', 'id_transaksi');
    }
        
    public function buku() {
        return $this->belongsTo(Buku::class, 'buku_id', 'id_buku');

    }

    public function getNominalSaatIniAttribute() {
        return $this->nominal - $this->nominal_bayar;
    }

    public function getTypeLabelAttribute() {
        return match($this->type) {
            0 => 'Telat',
            1 => 'Rusak',
            2 => 'Hilang',
            default => 'Tidak Diketahui'
        };
    }
}
