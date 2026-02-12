@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Detail Data Laporan
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Detail Data Laporan</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('laporanku.index') }}">Laporanku</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Detail</a></li>
            </ul>
        </div>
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

    <div class="space-y-4 text-[15px] min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm">
        <p class="font-medium text-gray-text">Buku</p>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('buku.show', $laporan->buku->id_buku) }}" class="group bg-gray-secondary transition cursor-pointer flex items-center rounded-lg shadow justify-center p-3 flex-col gap-3">
                <img src="{{ asset('storage/image/sampul/' . $laporan->buku->sampul) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($laporan->buku->judul_buku, 0, 17, '...') }}</span>
            </a>
        </div>

        @if(!$user_page)
            <p class="font-medium text-gray-text">Pengguna Yang Meminjam</p>
            <div class="flex flex-wrap mt-2 gap-3">
                <a href="{{ route('user.show', $laporan->user->id_user) }}" class="group flex gap-1.5 items-center bg-gray-secondary transition rounded-full px-2.5 py-1 cursor-pointer">
                    <img src="{{ $laporan->user->profil ? asset('storage/image/profil/' . $laporan->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $laporan->user->nama) . '&background=random&length=2'}}" class="size-6 rounded-full object-cover" alt="">
                    <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($laporan->user->nama, 0, 8, '...') }}</span>
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tipe</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">Buku {{ $laporan->typeLabel }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Total Buku</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $laporan->total_buku }}</span>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('laporanku.edit', $laporan) }}" type="submit" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil' ></i> Edit
            </a>

            {{-- <form action="{{ route('aktifasi_toggle', ['id' => $user->id_user]) }}" method="POST">
                @method('PUT')
                @csrf
                <button id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Mengaktifasi Data Ini" type="submit" class="rounded-lg {{ $user->is_aktif == 0 ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600' }} px-5 py-2 text-sm font-medium text-white flex items-center gap-2">
                    {!! $user->is_aktif == 0
                        ? "<i class='bx bx-check'></i> Aktifasi"
                        : "<i class='bx bx-x'></i> Nonaktif"
                    !!}

                </button>
            </form> --}}

            <form action="{{ route('laporanku.destroy', $laporan) }}" method="POST">
                @method('DELETE')
                @csrf
                <button id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini" type="submit" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                    <i class='bx bxs-trash' ></i> Hapus
                </button>
            </form>
            
        </div>
    </div>

@endsection
