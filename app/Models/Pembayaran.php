<?php

namespace App\Models;

use App\Models\Denda;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $guarded = ['id_pembayaran'];

    public function denda()
    {
        return $this->belongsTo(Denda::class, 'denda_id', 'id_denda');
    }

    public function getStatusLabelAttribute() {
        return match($this->status) {
            '0' => 'Pending',
            '1' => 'Sukses',
            '2' => 'Gagal',
            '3' => 'Kadaluwarsa',
            '4' => 'Batal',
            '5' => 'Kembali',
            default => 'Tidak Diketahui'
        };
    }
}
