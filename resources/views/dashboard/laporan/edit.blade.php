@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Pengajuan Laporan
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Pengajuan Laporan</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('laporanku.index') }}">Laporanku</a></li>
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

    <form method="POST" action="{{ route('laporanku.update', $laporan) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('PUT')
        @csrf

        <!--- Select Option Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Pilih Buku Pinjaman</label>
            <select name="transaksi_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                @foreach ($transaksi as $transaksi) 
                    @if(old('buku_id', $laporan->buku_id) == $transaksi->buku->id_buku)
                        <option class="bg-background" value="{{ $transaksi->id_transaksi }}" selected>({{ $transaksi->buku->kode_buku }}) - {{ $transaksi->buku->judul_buku }} (Pinjaman : {{ $transaksi->pinjamanSaatIni }})</option>
                    @else  
                        <option class="bg-background" value="{{ $transaksi->id_transaksi }}">({{ $transaksi->buku->kode_buku }}) - {{ $transaksi->buku->judul_buku }} (Pinjaman : {{ $transaksi->pinjamanSaatIni }})</option>
                    @endif
                @endforeach
            </select>
        </div>
        @error('buku_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        {{-- <!--- Select Option User -->
        @if(!$user_page)
            <div class="space-y-1">
                <label class="text-sm font-medium text-gray-text">Pilih Pengguna</label>
                <select name="user_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                    @foreach ($user as $user) 
                        @if(old('user_id') == $user->id_user)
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
        @endif --}}

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Jumlah Buku</label>
            <input type="number" value="{{ old('total_buku', $laporan->total_buku) }}" name="total_buku" placeholder="Masukkan Jumlah Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('total_buku')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!--- Select Option User -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Tipe Laporan</label>
            <select name="type" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                <option class="bg-background" value="0" {{ old('type', $laporan->type) == "0" ? "selected" : '' }}>Buku Rusak</option>
                <option class="bg-background" value="1" {{ old('type', $laporan->type) == "1" ? "selected" : '' }}>Buku Hilang</option>
            </select>
        </div>
        @error('type')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil' ></i> Edit
            </button>
        </div>

    </form>

@endsection