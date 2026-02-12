@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | List Pembayaran
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">List Pembayaran</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Pembayaran</a></li>
            </ul>
        </div>
    </div>

    <div class="p-5">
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
    </div>

    <form action="" method="GET" class="flex justify-end items-end min-[600px]:items-center flex-col min-[600px]:flex-row gap-2 mt-5">
        <!-- Search -->
        <select name="order" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue [&>option]:bg-background">
            <option value="newest" {{ request('order') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option value="oldest" {{ request('order') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>

        <select name="status" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue [&>option]:bg-background">
            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Sukses</option>
            <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Gagal</option>
            <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Kadaluwarsa</option>
            <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Batal</option>
            <option value="5" {{ request('status') == '5' ? 'selected' : '' }}>Kembali</option>
        </select>

    </form>

    <div class="mt-10 grid grid-cols-1 min-[950px]:grid-cols-2 min-[1700px]:grid-cols-3 gap-6 justify-items-center sm:justify-items-stretch">
            
        @forelse($pembayaran as $pembayaran)
            <div class="card_denda">
                <div class="image-container">
                    <div class="image-div">
                        <img src="{{ asset('/storage/image/sampul/' . ($pembayaran->denda->type == 0 ? $pembayaran->denda->transaksi->buku->sampul : $pembayaran->denda->buku->sampul)) }}" alt="Sampul">
                    </div>
                    <div class="badge-container">
                        <span class="animation-badge-container">
                            <span class="ping-pulse"></span>
                            <span class="ping-noanimate"></span>
                        </span>
                        {{ ucwords($pembayaran->type) }}
                    </div>
                </div>
                <div class="content-card-denda">
                    <div>
                        <h3 class="title-card">{{ $pembayaran->denda->type == 0 ? $pembayaran->denda->transaksi->buku->judul_buku : $pembayaran->denda->buku->judul_buku }}</h3>
                        <p class="deskripsi-card">{{ $pembayaran->denda->type == 0 ? $pembayaran->denda->transaksi->buku->kategori->nama_kategori : $pembayaran->denda->buku->kategori->nama_kategori }}</p>
                        <div class="info-card">
                            <div class="info-denda">
                                <p class="denda-label">Pembayaran</p>
                                <p class="denda-value">{{ rupiahFormatter($pembayaran->nominal) }}</p>
                            </div>
                            <div class="info-date">
                                <p class="date-label">Expired</p>
                                <p class="date-value">{{ $pembayaran->expired_time }}</p>
                            </div>
                        </div>
                    </div>
                    @if($pembayaran->status == 0)
                        <a href="{{ route('review_pembayaran', ['id' => $pembayaran->id_pembayaran]) }}" class="bayar_denda_btn">
                            <span>Bayar</span>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-base font-semibold text-center col-span-full">Tidak Ada Pembayaran</p>
        @endforelse

    </div>

@endsection