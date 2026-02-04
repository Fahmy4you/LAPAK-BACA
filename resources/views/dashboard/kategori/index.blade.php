@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Kategori Data 
@endsection

@section('container')
  <div class="title-container">
      <div>
          <h1 class="title">Kategori Data</h1>
          <ul class="breadcrumbs">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="divider">/</li>
              <li><a href="#" class="active">Kategori</a></li>
          </ul>
      </div>

      <a href="{{ route('kategori.create') }}" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah Data</a>
  </div>
  
  {{-- Success Alert --}}
  @if(session()->has('sukses'))
    <div class="flex mt-3 items-center gap-3 rounded-lg border border-green-500 bg-green-500/10 px-4 py-3 text-sm text-green-700 dark:text-text-white">
        <i class='bx bx-check-circle text-lg'></i>
        <span>{{ session('sukses') }}</span>
    </div>
  @endif

  {{-- Error Alert --}}
  @if(session()->has('error'))
      <div class="flex mt-3 items-center gap-3 rounded-lg border border-red-500 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-text-white">
          <i class='bx bx-x-circle text-lg'></i>
          <span>{{ session('error') }}</span>
      </div>
  @endif

  <form action="" method="GET" class="flex justify-end items-end min-[600px]:items-center flex-col min-[600px]:flex-row gap-2 mt-5">
        <!-- Search -->
        <div class="flex items-center w-full max-w-[400px] h-[40px] border rounded-lg overflow-hidden">
            <input type="text" value='{{ request('search') }}' name="search" placeholder="Cari data sesuai nama kategori..." class="flex-1 h-full px-3 text-[15px] border-0 outline-0 placeholder:text-gray-text"/>

            <button class="w-[50px] h-full bg-blue text-text-white focus:ring-2 focus:ring-blue">
                <i class="bx bx-search text-lg"></i>
            </button>
        </div>


        <!-- Order By -->
        <select name="order" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue">
            <option class="bg-background" value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Huruf A - Z</option>
            <option class="bg-background" value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Huruf Z - A</option>
            <option class="bg-background" value="newest" {{ request('order') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option class="bg-background" value="oldest" {{ request('order') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>
    </form>

  <div class="overflow-x-auto rounded-xl border mt-4 border-gray-secondary shadow-sm">
      <table class="min-w-full border-collapse text-sm">
          <thead class="bg-background-secondary text-gray-text">
              <tr>
                  <th class="px-4 py-3 text-left font-semibold">No</th>
                  <th class="px-4 py-3 text-left font-semibold hidden min-[600px]:table-cell">Kategori</th>
                  <th class="px-4 py-3 text-left font-semibold">Total Buku</th>
                  <th class="px-4 py-3 text-center font-semibold">Aksi</th>
              </tr>
          </thead>

          <tbody class="divide-y divide-gray-secondary bg-background-secondary">
              @forelse($categories as $category)
                  <tr class="hover:bg-background">
                      <td class="px-4 py-3">{{ $loop->iteration }}</td>
                      <td class="px-4 py-3 font-medium">{{ $category->nama_kategori }}</td>
                      <td class="px-4 py-3 font-medium hidden min-[600px]:table-cell">{{ $category->buku->count() }}</td>
                      <td class="px-4 py-3 flex justify-center items-center gap-2">
                          <a href="{{ route('kategori.show', $category->id_kategori) }}"
                          class="inline-flex btn-primary-table">
                              <i class='bx bxs-info-circle'></i> Info
                          </a>
                          <a href="{{ route('kategori.edit', $category->id_kategori) }}" class="hidden min-[900px]:inline-flex btn-primary-table">
                              <i class='bx bxs-pencil'></i> Edit
                          </a>

                          <form action="{{ route('kategori.destroy', $category->id_kategori) }}" class="hidden min-[900px]:block" method="POST">
                            @method('DELETE')
                            @csrf
                            <button data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" id="btn-delete" type="submit" class="btn-danger-table">
                                <i class='bx bxs-trash'></i> Hapus
                            </button>
                          </form>

                      </td>
                  </tr>
              
              @empty
                  <tr>
                      <td colspan="100%" class="py-3 font-semibold text-center">
                          Data Kategori Kosong
                      </td>
                  </tr>
              @endforelse
          </tbody>
      </table>
  </div>
@endsection