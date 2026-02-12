<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Denda;
use Illuminate\Http\Request;
use App\Services\DendaCalculatorService;

class DendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Denda::query();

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

        match($request->pelunasan) {
            'lunas'         => $query->whereColumn('nominal', '=', 'nominal_bayar'),
            'belum_lunas'   => $query->whereColumn('nominal', '!=', 'nominal_bayar'),
            default         => $query
        };

        match($request->type) {
            'telat'         => $query->where('type', 0),
            'rusak'         => $query->where('type', 1),
            'hilang'        => $query->where('type', 2),
            default         => $query
        };
        
        $data = $query->get();
        return view('dashboard.denda.index', [
            'denda' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.denda.create', [
            'buku' => Buku::all(),
            'user' => User::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'buku_id' => 'required|exists:buku,id_buku',
            'user_id' => 'required|exists:user,id_user',
            'nominal' => 'required|integer|min:1000',
            'nominal_bayar' => 'required|integer',
            'total_buku' => 'required|integer|min:1',
            'type' => 'required|in:1,2'
        ]);

        try {
            $createData = Denda::create($validate);

            return redirect()->route('denda.index')->with('sukses', 'Berhasil Menambahkan Data Denda');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Menambahkan Data Denda');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $denda = Denda::findOrFail($id);

        return view('dashboard.denda.detail',[
            'denda' => $denda
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $denda = Denda::findOrFail($id);

        return view('dashboard.denda.edit', [
            'buku' => Buku::all(),
            'user' => User::all(),
            'denda' => $denda
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $denda = Denda::findOrFail($id);
        $validate = $request->validate([
            'buku_id' => 'required|exists:buku,id_buku',
            'user_id' => 'required|exists:user,id_user',
            'nominal' => 'required|integer|min:1000',
            'nominal_bayar' => 'required|integer|min:1000',
            'total_buku' => 'required|integer|min:1',
            'type' => 'required|in:1,2'
        ]);

        try {
            $denda->update($validate);
            return redirect()->route('denda.index')->with('sukses', 'Berhasil Mengedit Data Denda');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Mengedit Data Denda');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $denda = Denda::findOrfail($id);

        try {
            $denda->delete();
            return redirect()->route('denda.index')->with('sukses', 'Berhasil menghapus data denda'); 
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat penghapusan denda'); 

        }
    }

    public function bayar_denda(Request $request, string $id) {
        $denda = Denda::find($id);

        try {
            if($denda == null) {
                return redirect()->back()->with('error', 'Data denda tidak ditemukan');
            }

            if(!$request->filled('nominal')) {
                return redirect()->back()->with('error', 'Data nominal harus di inputkan'); 
            }

            if (!is_numeric($request->nominal)) {
                return back()->with('error', 'Nominal harus berupa angka');
                }
                
            if($request->nominal > $denda->nominalSaatIni) {
                return back()->with('error', 'Nominal tidak boleh lebih dari denda saat ini');
            }
                
            if($denda->nominal >= $denda->nominal_bayar) {
                return back()->with('error', 'Denda ini sudah lunas');

            }

            if(auth()->check()) {
                $pembayaran = $denda->nominal_bayar + $request->nominal;
                if(auth()->user()->role_id == 1) {
                    $denda->update(['nominal_bayar' => $pembayaran]);
                    
                } else {
                    if(auth()->user()->id_user != $denda->user_id) {
                    $denda->update(['nominal_bayar' => $pembayaran]);

                    } else {    
                        return redirect()->back()->with('error', '403 Forbidden data ini bukan milik anda'); 
                    }
                }
            } else {
                return redirect()->back()->with('error', 'Anda masih belum login'); 
            }

            return redirect()->back()->with('sukses', 'Berhasil mengubah data pembayaran denda'); 
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat pemrosesan denda'); 
        }
    }
            
    public function denda_refresh() {
        try {
            DendaCalculatorService::processDaily();
            return redirect()->back()->with('sukses', 'Berhasil menghitung ulang denda'); 
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat pemrosesan denda'); 

        }
    }
}
