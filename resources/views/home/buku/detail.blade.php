@extends('home.layouts.main')

@section('title')
    {{ $buku->judul_buku ?? 'Buku Tidak Ditemukan' }}
@endsection

@section('container')
    <x-navbar-home 
    :link="[
        'beranda'               => route('home'),
        'buku_populer'          => route('buku.home'),
        'kategori_populer'      => route('kategori.home'),
        'tentang_kami'          => route('home') . '#tentang',
    ]"
    linkbtn="{{ route('login') }}" linkactive="buku_populer" :sectionscriptjs="false" />

    <div class="halaman-detail-buku">
        <div class="card-container {{ true ? 'grid-cols-1 min-[1110px]:grid-cols-3' : 'grid-cols-1' }}">

            <!-- DETAIL BUKU -->
            <div class="card-buku">
                <div class="card-content-buku">

                    <div class="main-content-card-buku">
                        <!-- Cover -->
                        <img
                            src="{{ asset('storage/image/sampul/' . $buku->sampul) }}"
                            alt="Cover Buku"
                            class="image-card-buku"
                        />

                        <!-- Info -->
                        <div class="info-card-buku">
                            <h1 class="title-card-buku">{{ $buku->judul_buku }}</h1>
                            <p class="paragraph-card-buku">oleh <b>{{ $buku->penulis }}</b></p>

                            <div class="detail-info-card-buku">
                                <p><span>Kategori : </span>{{ $buku->kategori->nama_kategori }}</p>
                                <p><span>Kode Buku : </span>{{ $buku->kode_buku }}</p>
                                <p><span>Penerbit : </span>{{ $buku->penerbit }}</p>
                                <p><span>Tgl. Terbit : </span>{{ $buku->tanggal_terbit }}</p>
                                <p class="stok-info-card-buku">
                                    <span>Stok : </span>
                                    <span class="{{ $buku->stok <= 0 ? 'text-red-500' : "text-green-500" }}">{{ $buku->stok <= 0 ? 'Tidak Tersedia' : "Tersedia ($buku->stok)" }}</span>
                                </p>
                                <div class="flex flex-col min-[460px]:flex-row items-start min-[460px]:items-center gap-3">
                                    <form action="{{ route('favorit_toggle', ['id' => $buku->id_buku]) }}" method="POST" class="mt-3">
                                        @csrf
    
                                        <button
                                            type="submit"
                                            class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition cursor-pointer
                                            {{ $isFavorit 
                                                ? 'bg-red-500 hover:bg-red-600 text-white' 
                                                : 'bg-gray-200 hover:bg-gray-300 text-gray-700' }}">
                                            <i class="bx {{ $isFavorit ? 'bxs-heart' : 'bx-heart' }} text-lg"></i>
    
                                            {{ $isFavorit ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('download_qr', ['type' => 'buku', 'id' => $buku->id_buku]) }}" method="POST" class="mt-3">
                                        @csrf
    
                                        <button
                                            type="submit"
                                            class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition cursor-pointer bg-blue">
                                            <i class="bx bx-qr-scan text-lg"></i>
                                            Kode QR
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="deskripsi-card-buku">
                        <h2>Deskripsi Buku</h2>
                        <p>
                            {{ $buku->deskripsi }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- FORM PEMINJAMAN -->
            {{-- @if(auth()->check()) --}}
                <div class="form-peminjaman-buku">
                    <div class="card-form-peminjaman-buku">

                        <h2 class="title-form-peminjaman-buku">
                            Form Peminjaman
                        </h2>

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
                        
                        <form action="{{ route('transaksi_pinjam') }}" method="POST">
                            @csrf
                            <input type="hidden" name="buku_id" value="{{ $buku->id_buku }}">
                            <!-- Tanggal Pinjam -->
                            <div class="input-container">
                                <label>Tanggal Pinjam</label>
                                <input type="date" value="{{ old('tanggal_pinjam') }}" placeholder="Masukkan tanggal pinjam..." name="tanggal_pinjam"/>

                                @error('tanggal_pinjam')
                                    <p>{{ $message }}</p>
                                @enderror
                            </div>
                            <!-- Tanggal Kembali -->
                            <div class="input-container">
                                <label>Tanggal Kembali</label>
                                <input type="date" value="{{ old('tanggal_kembali') }}" placeholder="Masukkan tanggal kembali..." name="tanggal_kembali"/>

                                @error('tanggal_kembali')
                                    <p>{{ $message }}</p>
                                @enderror
                            </div>
                            <!-- Total Buku -->
                            <div class="input-container">
                                <label>Total Buku</label>
                                <input type="number" value="{{ old('total_pinjam') }}" placeholder="Masukkan jumlah buku..." class="placeholder:text-gray-text" name="total_pinjam"/>

                                @error('total_pinjam')
                                    <p>{{ $message }}</p>
                                @enderror
                            </div>


                            <!-- Button -->
                            <button type="submit">
                                Pinjam Buku
                            </button>
                        </form>

                    </div>
                </div>
            {{-- @endif --}}

        </div>

        <div class="container-transaksi">
            <h1 class="title-container-transaksi">Peminjam Buku</h1>
    
            <div class="container-card-transaksi">
                @foreach($transaksi as $transaksi)
                    <div class="card-transaksi">
                        <!-- Card User -->
                        <div class="card-transaksi-content">
        
                            <!-- Avatar -->
                            <img
                                src="{{ $transaksi->user->profil ? asset('storage/image/profil/' . $transaksi->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $transaksi->user->nama) . '&background=random&length=2'}}"
                                alt="User"
                            />
        
                            <!-- Info -->
                            <div class="info-transaksi">
                                <h3 class="nama-user-transaksi">
                                    {{ mb_strimwidth($transaksi->user->nama, 0, 20, '...') }}
                                </h3>
        
                                <p class="tanggal-transaksi">
                                    <span>{{ $transaksi->tanggal_pinjam }}</span>
                                    —
                                    <span>{{ $transaksi->tanggal_kembali }}</span>
                                </p>
        
                                <p class="total-buku-transaksi">
                                    Total Buku : 
                                    <span>{{ $transaksi->total_pinjam }} Buku</span>
                                </p>
                            </div>
        
                        </div>
        
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    


@endsection