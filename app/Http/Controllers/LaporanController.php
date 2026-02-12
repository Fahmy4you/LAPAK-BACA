<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Laporan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Laporan::where('user_id', auth()->user()->id_user);
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id_denda', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('username', 'like', "%{$search}%");
                    });
            });
        }

        match($request->order) {
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('created_at', 'asc')
        };

        return view('dashboard.laporan.index', [
            'laporan' => $query->get(),
            'user_page' => true
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.laporan.create', [
            'transaksi' => Transaksi::where('status', 1)->where('user_id', auth()->user()->id_user)->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'transaksi_id' => 'required|exists:transaksi,id_transaksi',
            'total_buku' => 'required|integer|min:1',
            'type' => 'required|in:0,1'
        ]);

        $transaksi = Transaksi::find($validate['transaksi_id']);
        if(!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan pilih buku yang benar');
        }

        if($validate['total_buku'] > $transaksi->pinjamanSaatIni) {
            return redirect()->back()
                        ->withErrors(['total_buku' => 'Total Buku Lebih Dari Buku Yang Kamu Pinjam'])
                        ->withInput();
        }

        $validate['user_id'] = auth()->user()->id_user;
        $validate['buku_id'] = $transaksi->buku_id;

        try {
            $createData = Laporan::create($validate);

            return redirect()->route('laporanku.index')->with('sukses', 'Berhasil Mengajukan Laporan');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Mengajukan Laporan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // BUG bisa siapaun
        $laporan = Laporan::findOrFail($id);

        return view('dashboard.laporan.detail', [
            'laporan' => $laporan,
            'user_page' => true
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $laporan = Laporan::findOrFail($id);

        return view('dashboard.laporan.edit', [
            'laporan' => $laporan,
            'transaksi' => Transaksi::where('status', 1)->where('user_id', auth()->user()->id_user)->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $laporan = Laporan::findOrFail($id);

        $validate = $request->validate([
            'transaksi_id' => 'required|exists:transaksi,id_transaksi',
            'total_buku' => 'required|integer|min:1',
            'type' => 'required|in:0,1'
        ]);

        $transaksi = Transaksi::find($validate['transaksi_id']);
        if(!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan pilih buku yang benar');
        }

        if($validate['total_buku'] > $transaksi->pinjamanSaatIni) {
            return redirect()->back()
                        ->withErrors(['total_buku' => 'Total Buku Lebih Dari Buku Yang Kamu Pinjam'])
                        ->withInput();
        }

        $validate['user_id'] = auth()->user()->id_user;
        $validate['buku_id'] = $transaksi->buku_id;

        
        try {
            $laporan->update($validate);
            return redirect()->route('laporanku.index')->with('sukses', 'Berhasil Mengedit Mengajukan Laporan');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Mengedit Mengajukan Laporan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $deleteData = Laporan::findOrFail($id);
            $deleteData->delete();

            return redirect()->back()->with('sukses', 'Berhasil menghapus pengajuan laporan');
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus pengajuan laporan');
        }
    }

    public function buat_laporan(Request $request) {
        // BUG SIAPA AJA BOLEH
        try {
            $validator = Validator::make($request->all(), [
                'buku_id' => 'required|exists:buku,id_buku',
                'transaksi_id' => 'required|exists:transaksi,id_transaksi',
                'type' => 'required|in:0,1',
                'total_buku' => 'required|integer|min:1',
            ]);

            if($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            Laporan::create([
                'user_id' => auth()->user()->id_user,
                'transaksi_id' => $request->transaksi_id,
                'buku_id' => $request->buku_id,
                'type' => $request->type,
                'total_buku' => $request->total_buku,
            ]);

            return redirect()->back()->with('sukses', 'Berhasil mengajukan laporan');
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengajukan laporan');
        }
    }

    public function laporanAdmin(Request $request) {
        $query = Laporan::query();
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id_denda', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('username', 'like', "%{$search}%");
                    });
            });
        }

        match($request->order) {
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('created_at', 'asc')
        };

        return view('dashboard.laporan.index', [
            'laporan' => $query->get(),
            'user_page' => false
        ]);
    }

    public function terima_laporan(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'id_laporan' => 'required|exists:laporan,id_laporan',
                'nominal' => 'required|integer'
            ]);

            if($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors()->first());
            }

            $laporan = Laporan::find($request->id_laporan);
            if($laporan == null) {
                return redirect()->back()->with('error', 'Laporan Ini Tidak Ada');
            }

            $denda = Denda::create([
                'user_id' => $laporan->user_id,
                'buku_id' => $laporan->buku_id,
                'nominal' => $request->nominal,
                // Soalnya di denda 1 = Rusak Dan 2 Itu Hilang
                'type' => $laporan->type == 0 ? 1 : 2,
                'total_buku' => $laporan->total_buku
            ]);

            $transaksi = Transaksi::find($laporan->transaksi_id);

            if(!$transaksi) {
                return redirect()->back()->with('error', 'Transaksi Id Tidak Ada');
            }

            $transaksi->update(['jumlah_dikembalikan' => $transaksi->jumlah_dikembalikan + $laporan->total_buku]);

            $laporan->delete();

            return redirect()->back()->with('sukses', 'Berhasil menerima laporan, denda dibuat dengan id: ' . $denda->id_denda);
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal menerima laporan');
        }

    }
}
