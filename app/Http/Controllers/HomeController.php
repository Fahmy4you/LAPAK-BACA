<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Denda;
use App\Models\Kategori;
use App\Helper\Signature;
use App\Models\Pembayaran;
use App\Models\Transaksi; 
use App\Models\Buku_Favorit;
use Illuminate\Http\Request;
use App\Constant\RoleConstant;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\HandleQRService;
use App\Constant\PembayaranConstant;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class HomeController extends Controller
{
    public function index() {
        $totalBuku = Buku::count();
        $totalTransaksi = Transaksi::count();
        $totalKategori = Kategori::count();
        $totalUser = User::count();

        $bukuPopuler = Buku::withCount([
            'transaksi as total_pinjam' => function($query) {
                $query->where('status', 1);
            }
        ])->orderByDesc('total_pinjam')->limit(8)->get();

        $kategori = Kategori::withCount('buku')
                            ->orderByDesc('buku_count');
        
        $kategoriPopulerTotal30 = $kategori->limit(30)->get();
        $kategoriPopuler = $kategori->limit(6)->get();

        return view('home.landing', [
            'totalBuku' => $totalBuku,
            'totalTransaksi' => $totalTransaksi,
            'totalUser' => $totalUser,
            'totalKategori' => $totalKategori,
            'kategoriPopuler' => $kategoriPopuler,
            'bukuPopuler' => $bukuPopuler,
            'kategoriPopulerTotal30' => $kategoriPopulerTotal30
        ]);
    }

    public function buku(Request $request) {
        $query = Buku::query();

        if($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_buku', 'like', "%$request->search%")
                    ->orWhere('kode_buku', 'like', "%$request->search%");
            });
        }


        if($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        
        $buku = $query->get();
        $kategori = Kategori::withCount('buku')->get();

        return view('home.buku.index', [
            'buku' => $buku,
            'kategori' => $kategori
        ]);
    }

    public function kategori(Request $request) {
        $query = Kategori::query();

        if($request->has('search')) {
            $query->where('nama_kategori', 'like', "%$request->search%");
        }

        $kategori = $query->get();

        return view('home.kategori.index', [
            'kategori' => $kategori
        ]);
    }

    public function buku_detail(string $id) {
        $buku = Buku::findOrFail($id);
        $transaksi = Transaksi::where('buku_id', $id)
                                ->where('status', 1)
                                ->get();

        $isFavorit = false;
        if(auth()->check()) {
            $isFavorit = Buku_Favorit::where('user_id', auth()->user()->id_user)
                                    ->where('buku_id', $buku->id_buku)
                                    ->exists();
        }

        return view('home.buku.detail', [
            'buku' => $buku,
            'transaksi' => $transaksi,
            'isFavorit' => $isFavorit
        ]);
    }

    public function scan_qr() {
        return view('home.scan_qr');
    }

    public function download_qr(string $type, string $id) {
        try {
            if($type == "buku") {
                $buku = Buku::findOrFail($id);

                $payload = "type=buku|id=$buku->id_buku";
                $sig = Signature::makeSignatureWithKeyApp($payload);
                $qrData = "$payload|sig=$sig";
                $svg = QrCode::format('svg')->size(250)->generate($qrData);

                // encode SVG ke base64
                $qr = 'data:image/svg+xml;base64,' . base64_encode($svg);
                // return view('pdf.qr', [
                //     'qr' => $qr,
                //     'type' => $type,
                //     'data' => $buku
                // ]);

                $pdf = Pdf::loadView(('pdf.qr'), [
                    'qr' => $qr,
                    'data' => $buku,
                    'type' => $type
                ])->setPaper('A4', 'potrait');

                // return $pdf->stream("qr-buku-{$id}.pdf");
                return $pdf->download("qr-buku-{$id}.pdf");
            } else if($type == "transaksi") {
                $transaksi = Transaksi::findOrFail($id);

                if(auth()->check()) {
                    if(auth()->user()->role_id != RoleConstant::ADMIN) {
                        if(auth()->user()->id_user != $transaksi->user_id) {
                            abort(403, 'Transaksi Ini Bukan Milik Anda');
                        }
                    }
                } else {
                    abort(401, 'Harus login terlebih dahulu');
                }

                $payload = "type=transaksi|id=$transaksi->id_transaksi";
                $sig = Signature::makeSignatureWithKeyApp($payload);
                $qrData = "$payload|sig=$sig";
                $svg = QrCode::format('svg')->size(250)->generate($qrData);

                // encode SVG ke base64
                $qr = 'data:image/svg+xml;base64,' . base64_encode($svg);
                // return view('pdf.qr', [
                //     'qr' => $qr,
                //     'type' => $type,
                //     'data' => $buku
                // ]);

                $pdf = Pdf::loadView(('pdf.qr'), [
                    'qr' => $qr,
                    'data' => $transaksi,
                    'type' => $type
                ])->setPaper('A4', 'potrait');

                return $pdf->download("qr-transaksi-{$id}.pdf");


            } else {
                return redirect()->back()->with('error', 'Type QR yang didownload tidak diketahui');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal saat melakukan download QR');
        }
    }

    public function execute_qr(Request $request) {
        if(!$request->filled('decodedText')){
            return response()->json([
                'sukses' => false,
                'pesan' => "Decode Text Tidak Ditemukan"
            ]);
        }

        $decodedText = $request->decodedText;
        parse_str(str_replace('|', '&', $decodedText), $data);

        if(!isset($data['type'], $data['sig'])) {
            return response()->json([
                'sukses' => false,
                'pesan' => "Data Type Atau Signature Tidak Ada"
            ]);
        }

        // VALIDASI SIGNATURE
        $payload = collect($data)
                    ->except('sig')
                    ->map(fn($v, $k) => "{$k}={$v}")
                    ->implode('|');

        $valid = hash_hmac('sha256', $payload, config('app.key'));
        if (!hash_equals($valid, $data['sig'])) {
            return response()->json([
                'sukses' => false,
                'pesan' => "QR Code Bukan Dari Kita"
            ]);
        }

        return match ($data['type']) {
            'buku' => HandleQRService::handleBuku($data),
            'transaksi' => HandleQRService::handleTransaksi($data),
            default => response()->json(['error' => true])
        };
    }

    public function callback(Request $request) {
        $serverKey = config('midtrans.server_key');
        $hash = hash('sha512', $request->order_id.$request->status_code.$request->gross_amount.$serverKey);

        if($hash == $request->signature_key) {
            $order = Pembayaran::where('kode_pembayaran', $request->order_id)->first();
            $transactionStatus = $request->transaction_status;

            if(!$order) {
                return response()->json(['sukses' => false, 'pesan' => 'Gagal memproses callback order tidak ada']);
            }

            if (in_array($transactionStatus, ['settlement', 'capture'])) {
                $order->update(['status' => '1']);
                $nominal = $request->gross_amount - PembayaranConstant::PAJAK;
                Denda::find($order->denda_id)->update(['nominal_bayar' => $nominal]);
            } 
            elseif ($transactionStatus == 'expire') {
                $order->update(['status' => '3']);
            }
            elseif ($transactionStatus == 'cancel') {
                $order->update(['status' => '4']);
            } elseif(in_array($transactionStatus, ['deny', 'failure'])) {
                $order->update(['status' => '2']);
            } elseif($transactionStatus == 'refund') {
                $order->update(['status' => '5']);
            } else {
                $order->update(['status' => '2']);

            }

            return response()->json(['sukses' => true, 'pesan' => 'Berhasil memproses callback']);
        } else {
            return response()->json(['sukses' => false, 'pesan' => 'Gagal memproses callback key tidak terpenuhi']);
        }
    }
}
