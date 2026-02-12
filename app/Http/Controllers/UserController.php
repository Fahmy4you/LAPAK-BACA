<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Helper\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $imageHelper;
    protected $profilPath = 'image/profil/';

    public function __construct(ImageHelper $imageHelper) {
        $this->imageHelper = $imageHelper;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Tampilkan User Yang Sudah Aktif
        $query = User::query()->where('is_aktif', 1);

        if($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('username', 'like', "%{$request->search}%");
            });
        }

        match($request->order) {
            'asc' => $query->orderBy('nama', 'asc'),
            'desc' => $query->orderBy('nama', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('nama', 'asc')
        };
        
        $data = $query->get();
        return view('dashboard.user.index', [
            'users' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('dashboard.user.create', [
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama' => 'required|min:2',
            'username' => 'required|min:3|unique:user,username',
            'password' => 'required|min:5|confirmed',
            'role_id' => 'required|exists:role,id_role',
            'is_aktif' => 'required|in:0,1',
            'profil' => 'nullable|image|mimes:jpg,png,jpeg|max:3072' // Max 3MB
        ]);

        try {  
            $file = null;
            if($request->hasFile('profil')) {
                $file = $request->file('profil');
                $file = $this->imageHelper->uploadImage($file, $this->profilPath);
            }

            $validate['profil'] = $file;
            $validate['password'] = Hash::make($validate['password']);

            $createData = User::create($validate);

            return redirect()->back()->with('sukses', 'Berhasil Menambahkan Data User');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Menambahkan Data User');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return view('dashboard.user.detail', [
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all(); 

        return view('dashboard.user.edit', [
            'user' => $user,
            'roles' => $roles
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'nama' => 'required|min:2',
            'username' => "required|min:3|unique:user,username,$id,id_user",
            'role_id' => 'required|exists:role,id_role',
            'profil' => 'nullable|image|mimes:jpg,png,jpeg|max:3072', // Max 3MB
            'inputHapus' => 'required|in:true,false',
            'is_aktif' => 'required|in:0,1',
        ]);

        
        try {
            $user = User::findOrFail($id);
            $profil = $user->profil;

            if($validate['inputHapus'] == "true")  {
                if($profil != null) {
                    $imageLama = $this->profilPath . $profil;
                    $this->imageHelper->deleteImage($imageLama);
                }

                $profil = null;
            }

            if($request->hasFile('profil')) {
                $file = $request->file('profil');

                if($profil != null) {
                    $profil = $this->imageHelper->uploadImage($file, $this->profilPath, $profil);
                } else {
                    $profil = $this->imageHelper->uploadImage($file, $this->profilPath);
                }
            }

            $validate['profil'] = $profil;

            $user->update($validate);

            $is_aktif = $user->is_aktif;

            if($is_aktif == 1) {
                return redirect()->route('user.index')->with('sukses', 'Berhasil Mengedit Data User');
            }

            return redirect()->route('aktifasi')->with('sukses', 'Berhasil Mengedit Data User');
        } catch(Exception $e) {

            return redirect()->back()->with('error', 'Gagal Mengedit Data User');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $deleteData = User::findOrFail($id);
            $is_aktif = $deleteData->is_aktif;

            if($deleteData->profil != null) {
                $imageLama = $this->profilPath . $deleteData->profil;
                $this->imageHelper->deleteImage($imageLama);
            }

            $deleteData->delete();

            if($is_aktif == 1) {
                return redirect()->route('user.index')->with('sukses', 'Berhasil Menghapus Data User');
            }

            return redirect()->route('aktifasi')->with('sukses', 'Berhasil Menghapus Data User');
        } catch(Exception $e) { 

            return redirect()->back()->with('error', 'Gagal Menghapus Data User');
        }
    }

    public function aktifasi(Request $request) {
        // Tampilkan User Yang Belum Aktif
        $query = User::query()->where('is_aktif', 0);

        if($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('username', 'like', "%{$request->search}%");
            });
        }

        match($request->order) {
            'asc' => $query->orderBy('nama', 'asc'),
            'desc' => $query->orderBy('nama', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('nama', 'asc')
        };
        
        $data = $query->get();
        return view('dashboard.user.aktifasi', [
            'users' => $data
        ]);
    }

    public function aktifasi_toggle(string $id) {
        try {
            $user = User::findOrFail($id);
            $is_aktif = $user->is_aktif;

            if($is_aktif == 1) {
                $is_aktif = 0;
            } else {
                $is_aktif = 1;
            }

            $user->update(['is_aktif' => $is_aktif]);

            return redirect()->back()->with('sukses', 'Berhasil Merubah Status Aktifasi User');

        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Gagal Merubah Status Aktifasi User');
        }
    }
}
