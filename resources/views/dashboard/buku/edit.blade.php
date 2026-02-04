@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Data Buku
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Data Buku</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('buku.index') }}">Buku</a></li>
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

    <form method="POST" enctype="multipart/form-data" action="{{ route('buku.update', $buku->id_buku) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('PUT')
        @csrf
        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Kode Buku</label>
            <input type="text" value="{{ old('kode_buku', $buku->kode_buku) }}" name="kode_buku" placeholder="Masukkan Kode Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('kode_buku')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Judul Buku</label>
            <input type="text" value="{{ old('judul_buku', $buku->judul_buku) }}" name="judul_buku" placeholder="Masukkan Judul Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('judul_buku')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Penulis Buku</label>
            <input type="text" value="{{ old('penulis', $buku->penulis) }}" name="penulis" placeholder="Masukkan Penulis Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('penulis')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Penerbit Buku</label>
            <input type="text" value="{{ old('penerbit', $buku->penerbit) }}" name="penerbit" placeholder="Masukkan Penerbit Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('penerbit')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Date -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Tanggal Terbit</label>
            <input type="date" value="{{ old('tanggal_terbit', $buku->tanggal_terbit) }}" name="tanggal_terbit" placeholder="Masukkan Tanggal Terbit Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('tanggal_terbit')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Date -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Stok Buku</label>
            <input type="number" value="{{ old('stok', $buku->stok) }}" name="stok" placeholder="Masukkan Stok Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('stok')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!--- Select Option Kategori -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Kategori</label>
            <select name="kategori_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">
                @foreach ($categories as $kategori) 
                    @if(old('kategori_id', $buku->kategori_id) == $kategori->id_kategori)
                        <option class="bg-background" value="{{ $kategori->id_kategori }}" selected>{{ $kategori->nama_kategori }}</option>
                    @else  
                        <option class="bg-background" value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        @error('kategori_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Deskripsi</label>
            <textarea name="deskripsi" placeholder="Masukkan Deskripsi Buku..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
        </div>
        @error('deskripsi')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <label class="text-sm font-medium text-gray-text mt-5">Pilih Sampul Buku</label>
        <div id="avatarWrapper" data-isrequired="true" class="w-[100px] h-[125px] group rounded overflow-hidden relative cursor-pointer">

            <div class="absolute inset-0 bg-black/40 flex items-center justify-center
                        opacity-0 group-hover:opacity-100 transition z-100">
                <i id="avatarIcon" class="bx bxs-pencil text-white text-xl"></i>
            </div>

            <input type="file" id="avatarInput" name="sampul" accept="image/*" class="hidden">

            <img id="avatarPreview"
                data-defaultsrc="{{ asset('/storage/image/sampul/' . $buku->sampul) }}"
                src="{{ asset('/storage/image/sampul/' . $buku->sampul) }}"
                class="size-full rounded object-cover">
        </div>
        @error('sampul')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="btn-primary-detail">
                <i class='bx bxs-pencil' ></i> Edit
            </button>
        </div>

    </form>

@vite('resources/js/image_previewer.js')

@endsection