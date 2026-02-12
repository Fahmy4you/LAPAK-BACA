@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Data Transaksi
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Data Transaksi</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Edit</a></li>
            </ul>
        </div>

    </div>

    {{-- Error Alert --}}
    @if(session()->has('error'))
        <div class="flex mt-3 items-center gap-3 rounded-lg border border-red-500 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-text-white">
            <i class='bx bx-x-circle text-lg'></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('transaksi.update', $transaksi->id_transaksi) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('PUT')
        @csrf

        <!--- Select Option Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Pilih Buku</label>
            <select name="buku_id" class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue">
                @foreach ($buku as $buku) 
                    @if(old('buku_id', $transaksi->buku_id) == $buku->id_buku)
                        <option class="bg-background" value="{{ $buku->id_buku }}" selected>({{ $buku->kode_buku }}) - {{ $buku->judul_buku }} (Stok : {{ $buku->stok }})</option>
                    @else  
                        <option class="bg-background" value="{{ $buku->id_buku }}">({{ $buku->kode_buku }}) - {{ $buku->judul_buku }} (Stok : {{ $buku->stok }})</option>
                    @endif
                @endforeach
            </select>
        </div>
        @error('buku_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!--- Select Option User -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Pilih Pengguna</label>
            <select name="user_id" class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue">
                @foreach ($user as $user) 
                    @if(old('user_id', $transaksi->user_id) == $user->id_user)
                        <option class="bg-background" value="{{ $user->id_user }}" selected>({{ $user->username }}) - {{ $user->nama }}</option>
                    @else  
                        <option class="bg-background" value="{{ $user->id_user }}">({{ $user->username }}) - {{ $user->nama }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        @error('user_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Date -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Tanggal Pinjam</label>
            <input type="date" value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam) }}" name="tanggal_pinjam" placeholder="Masukkan Tanggal Pinjam Buku..." class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('tanggal_pinjam')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Date -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Tanggal Kembali</label>
            <input type="date" value="{{ old('tanggal_kembali', $transaksi->tanggal_kembali) }}" name="tanggal_kembali" placeholder="Masukkan Tanggal Kembali Buku..." class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('tanggal_kembali')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Jumlah Peminjaman</label>
            <input type="number" value="{{ old('total_pinjam', $transaksi->total_pinjam) }}" name="total_pinjam" placeholder="Masukkan Jumlah Buku..." class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('total_pinjam')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Jumlah Dikembalikan</label>
            <input type="number" value="{{ old('jumlah_dikembalikan', $transaksi->jumlah_dikembalikan) }}" name="jumlah_dikembalikan" placeholder="Masukkan Jumlah Buku..." class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('jumlah_dikembalikan')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!--- Select Option User -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Status</label>
            <select name="status" class="w-full rounded-lg border border-gray-secondary placeholder:text-gray-text px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue">
                <option class="bg-background" value="0" {{ old('status') == "0" ? "selected" : '' }}>Ditunda</option>
                <option class="bg-background" value="1" {{ old('status') == "1" ? "selected" : '' }}>Disetujui</option>
                <option class="bg-background" value="2" {{ old('status') == "2" ? "selected" : '' }}>Dikembalikan</option>
                <option class="bg-background" value="3" {{ old('status') == "3" ? "selected" : '' }}>Ditolak</option>
            </select>
        </div>
        @error('status')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-blue px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil' ></i> Edit
            </button>
        </div>

    </form>

@endsection