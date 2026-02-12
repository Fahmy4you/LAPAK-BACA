<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Constant\RoleConstant;

class HandleQRService {
    public static function handleBuku(array $data) {
        return response()->json([
            'sukses' => true,
            'type' => 'buku',
            'redirect' => route('buku_detail', ['id' => $data['id']])
        ]);
    }

    public static function handleTransaksi(array $data) {
        if(auth()->check()) {
            $transaksi = Transaksi::select('id_transaksi', 'user_id')
                                    ->where('id_transaksi', $data['id'])
                                    ->first();

            if (!$transaksi) {
                return response()->json([
                    'sukses' => false,
                    'pesan'  => 'Transaksi tidak ditemukan'
                ], 404);
            }

            $user = auth()->user();
            $isAdmin = $user->role_id === RoleConstant::ADMIN;
            $isOwner = $transaksi->user_id === $user->id;

            // Bukan Admin
            if (!$isAdmin) {
                // transaksi bukan miliknya
                if (! $isOwner) {
                    return response()->json([
                        'sukses' => false,
                        'pesan'  => 'Transaksi ini bukan milik Anda'
                    ], 403);
                }

                // milik sendiri
                return response()->json([
                    'sukses' => true,
                    'type' => 'transaksi',
                    'redirect' => route('transaksi_user.show', $transaksi->id_transaksi)
                ]);
            }

            if ($isOwner) {
                // admin tapi transaksi milik sendiri
                return response()->json([
                    'sukses' => true,
                    'type' => 'transaksi',
                    'redirect' => route('transaksi_user.show', $transaksi->id_transaksi)
                ]);
            }

            // admin dan transaksi milik user lain
            return response()->json([
                'sukses' => true,
                'type' => 'transaksi',
                'redirect' => route('transaksi.show', $transaksi->id_transaksi)
            ]);


        } else {
            return response()->json([
                'sukses' => false,
                'pesan' => "Untuk Scan Transaksi Harus Login Terlebih Dahulu"
            ]);
        }
    }
}