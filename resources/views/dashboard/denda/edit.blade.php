@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Data Denda
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Data Denda</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('denda.index') }}">Denda</a></li>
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

    <form method="POST" action="{{ route('denda.update', $denda) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('put')
        @csrf

        <!--- Select Option Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Pilih Buku</label>
            <select name="buku_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                @foreach ($buku as $buku) 
                    @if(old('buku_id', $denda->buku_id) == $buku->id_buku)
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
            <select name="user_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                @foreach ($user as $user) 
                    @if(old('user_id', $denda->user_id) == $user->id_user)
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

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Nominal Awal</label>
            <input type="number" value="{{ old('nominal', $denda->nominal) }}" name="nominal" placeholder="Masukkan Nominal Denda..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('nominal')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Nominal Sudah DiBayar</label>
            <input type="number" value="{{ old('nominal_bayar', $denda->nominal_bayar) }}" name="nominal_bayar" placeholder="Masukkan Nominal Denda Yang Sudah DIbayar..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('nominal_bayar')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Jumlah Buku -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Jumlah Buku</label>
            <input type="number" value="{{ old('total_buku', $denda->total_buku) }}" name="total_buku" placeholder="Masukkan Jumlah Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('total_buku')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!--- Select Option User -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Tipe Denda</label>
            <select name="type" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                <option class="bg-background" value="0" {{ old('type', $denda->type) == "0" ? "selected" : '' }}>Buku Rusak</option>
                <option class="bg-background" value="1" {{ old('type', $denda->type) == "1" ? "selected" : '' }}>Buku Hilang</option>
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