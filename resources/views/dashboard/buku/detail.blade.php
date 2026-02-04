@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Detail Buku Data 
@endsection

@section('container')
  <div class="title-container">
      <div>
          <h1 class="title">Detail Buku Data</h1>
          <ul class="breadcrumbs">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="divider">/</li>
              <li><a href="{{ route('buku.index') }}">Buku</a></li>
                <li class="divider">/</li>
              <li><a href="#" class="active">Detail</a></li>
          </ul>
      </div>

  </div>

  <div class="space-y-4 text-[15px] min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm">
      <div class="w-[200px] h-[250px] rounded overflow-hidden shadow">
          <img src="{{ asset('storage/image/sampul/' . $buku->sampul) }}" alt="" class="h-full w-full object-cover">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Kode Buku</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->kode_buku }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Judul Buku</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->judul_buku }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Kategori</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->kategori->nama_kategori }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Penullis</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->penulis }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Penerbit</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->penerbit }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Tanggal Terbit</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->tanggal_terbit }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Stok</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->stok }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
          <span class="font-medium text-gray-text">Deskripsi</span>
          <span class="hidden sm:block">:</span>
          <span class="font-semibold text-text">{{ $buku->deskripsi }}</span>
      </div>
      <div class="flex justify-end gap-3">
          <a href="{{ route('buku.edit', $buku) }}" type="submit" class="btn-primary-detail">
              <i class='bx bxs-pencil' ></i> Edit
          </a>
          <form action="{{ route('buku.destroy', $buku) }}" method="POST">
              @method('DELETE')
              @csrf
              <button id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" type="submit" class="btn-danger-detail">
                  <i class='bx bxs-trash' ></i> Hapus
              </button>
          </form>
      </div>
  </div>
@endsection
