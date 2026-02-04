@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Hak Akses Data 
@endsection

@section('container')
  <div class="title-container">
      <div>
          <h1 class="title">Hak Akses Data</h1>
          <ul class="breadcrumbs">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="divider">/</li>
              <li><a href="#" class="active">Hak Akses</a></li>
          </ul>
      </div>

      <a href="{{ route('role.create') }}" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah Data</a>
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
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data sesuai nama hak akses..." class="flex-1 h-full px-3 text-[15px] border-0 outline-0 placeholder:text-gray-text"/>

            <button class="w-[50px] h-full bg-blue text-text-white focus:ring-2 focus:ring-blue">
                <i class="bx bx-search text-lg"></i>
            </button>
        </div>


        <!-- Order By -->
        <select name="order" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option class="bg-background" value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Nama A - Z</option>
            <option class="bg-background" value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Nama Z - A</option>
            <option class="bg-background" value="newest" {{ request('order') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option class="bg-background" value="oldest" {{ request('order') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>
    </form>


    <div class="overflow-x-auto rounded-xl border mt-3 border-gray-secondary shadow-sm">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-background text-gray-text">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Hak Akses</th>
                    <th class="px-4 py-3 text-left font-semibold hidden min-[600px]:table-cell">Total User</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-secondary bg-background-secondary">
                @forelse($roles as $role)
                    <tr class="hover:bg-background">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $role->role }}</td>
                        <td class="px-4 py-3 font-medium hidden min-[600px]:table-cell">{{ $role->users->count() }}</td>
                        <td class="px-4 py-3 flex justify-center items-center gap-2">
                            <a href="{{ route('role.show', $role->id_role) }}"
                                class="inline-flex btn-primary-table">
                                <i class='bx bxs-info-circle'></i> Info
                            </a>
                            <a href="{{ route('role.edit', $role->id_role) }}" class="hidden min-[900px]:inline-flex btn-primary-table">
                                <i class='bx bxs-pencil'></i> Edit
                            </a>

                            <form action="{{ route('role.destroy', $role->id_role) }}" class="hidden min-[900px]:block" method="POST">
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
                            Data Role Kosong
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection