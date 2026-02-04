@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Data Kategori
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Data Kategori</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('kategori.index') }}">Kategori</a></li>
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

    <form method="POST" action="{{ route('kategori.update', $kategori->id_kategori) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('PUT')
        @csrf
        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Nama Kategori</label>
            <input type="text" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" name="nama_kategori" placeholder="Masukkan Nama Kategori..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue placeholder:text-gray-text"/>
        </div>
        @error('nama_kategori')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="btn-primary-detail">
                <i class='bx bxs-pencil' ></i> Edit
            </button>
        </div>

    </form>



@endsection