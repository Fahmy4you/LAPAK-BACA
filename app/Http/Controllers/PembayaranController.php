<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Helper\Signature;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Constant\PembayaranConstant;
use Midtrans\Config as MidtransConfig;
use \Midtrans\CoreApi as MidtransCoreApi;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    public function pembayaran(Request $request) {
        $validator = Validator::make($request->all(), [
            'id_denda' => 'required|exists:denda,id_denda',
            'nominal' => 'required|integer'
        ]);

        try {
            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            $denda = Denda::findOrFail($request->id_denda);

            return view('dashboard.pembayaran.konfirmasi', [
                'nominal' => $request->nominal,
                'total' => $request->nominal + PembayaranConstant::PAJAK,
                'denda' => $denda
            ]);
        } catch(Exception) {
            return redirect()->route('list-denda');
        }
    }

    public function pembayaran_execute(Request $request) {
        $validator = Validator::make($request->all(), [
            'denda_id' => 'required|exists:denda,id_denda',
            'nominal' => 'required|integer',
            'payment' => 'required|in:qris,gopay'
        ]);

        try {
            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            // Cek User Ini Sudah Pernah Membuat Data Pembayaran Atau Belum
            $punyaPembayaranAktif = Pembayaran::where('status', 0)
                                            ->whereHas('denda', function ($query) {
                                                $query->where('user_id', auth()->id());
                                            })
                                            ->exists();
            if ($punyaPembayaranAktif) {
                return redirect()->back()->with('error', 'Anda masih memiliki pembayaran yang belum diselesaikan.');
            }

            $signature = Signature::createSignatureKodePembayaran(auth()->user()->username, $request->denda_id);

            MidtransConfig::$serverKey = config('midtrans.server_key');
            $params = [
                'transaction_details' => [
                    'order_id' => $signature,
                    'gross_amount' => $request->nominal + PembayaranConstant::PAJAK,
                ],
                'payment_type' => 'gopay',
                'gopay' => [
                    'enable_callback' => true,                // optional
                    'callback_url' => 'https://webhook.site/7ac147f3-7d48-4f50-88fb-5c5593e70221'   // optional
                ]
            ];

            $response = MidtransCoreApi::charge($params);

            $action = $request->payment == 'gopay' ? $response->actions[0]->url : $response->actions[1]->url;
            $pembayaran = Pembayaran::create([
                'denda_id' => $request->denda_id,
                'nominal' => $request->nominal,
                'status' => 0,
                'action' => $action,
                'type' => $request->payment,
                'kode_pembayaran' => $signature,
                'expired_time' => $response->expiry_time
            ]);

            return redirect()->route('review_pembayaran', ['id' => $pembayaran->id_pembayaran]);
        } catch(Exception) {
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }
        

    }

    public function review_pembayaran(string $id) {
        $pembayaran = Pembayaran::findOrFail($id);

        return view('dashboard.pembayaran.review', [
            'pembayaran' => $pembayaran
        ]);
    }
}
