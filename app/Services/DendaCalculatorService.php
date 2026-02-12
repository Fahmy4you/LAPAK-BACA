<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Denda;
use App\Models\Transaksi;


class DendaCalculatorService {
    const PEMBAYARAN_PERHARI = 3000;
    const DISPENSASI_TELAT = 3; // Maka denda akan dihitung mulai dari dia telat selama 3 hari atau hari ke 4 nya mulai dihitung

    public static function processDaily(): void {
        $hariIni = Carbon::today();

        $transaksis = Transaksi::where('status', 1)
            ->whereDate('tanggal_kembali', '<=', $hariIni->copy()->subDays(self::DISPENSASI_TELAT))
            ->get();

        foreach ($transaksis as $transaksi) {
            $hariTelat = Carbon::parse($transaksi->tanggal_kembali)
                ->diffInDays($hariIni);

            $hariDenda = $hariTelat - self::DISPENSASI_TELAT;

            if ($hariDenda <= 0) {
                continue;
            }

            $denda = Denda::firstOrCreate(
                [
                    'transaksi_id' => $transaksi->id_transaksi,
                    'type' => 0
                ],
                [
                    'user_id' => $transaksi->user_id,
                    'nominal' => 0,
                    'nominal_bayar' => 0,
                    'last_denda_date' => null
                ]
            );

            // 🔑 kunci anti double increment
            if ($denda->last_denda_date == $hariIni->toDateString()) {
                continue;
            }

            $nominalHariIni =
                self::PEMBAYARAN_PERHARI * $transaksi->pinjamanSaatIni;

            $denda->increment('nominal', $nominalHariIni);

            $denda->update([
                'last_denda_date' => $hariIni
            ]);
        }
    }

}