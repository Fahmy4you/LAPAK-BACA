@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Denda
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">List Denda</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Denda</a></li>
            </ul>
        </div>

        <a href="{{ route('pembayaran_list') }}" class="btn-plus"> <i class='bx bxs-wallet' ></i> Pembayaran</a>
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
        <div class="flex items-center w-full max-w-[400px] h-[40px] border rounded-lg overflow-hidden">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data id denda atau buku..." class="flex-1 h-full px-3 text-[15px] border-0 outline-0 placeholder:text-gray-text"/>

            <button class="w-[50px] h-full bg-blue text-text-white focus:ring-2 focus:ring-blue">
                <i class="bx bx-search text-lg"></i>
            </button>
        </div>

    </form>

    <div class="mt-10 grid grid-cols-1 min-[950px]:grid-cols-2 min-[1700px]:grid-cols-3 gap-6 justify-items-center sm:justify-items-stretch">
            
        @forelse($denda as $denda)
            <div data-id="{{ $denda->id_denda }}" data-judul="Bayar Denda Buku {{ $denda->typeLabel }}" data-max="{{ $denda->nominalSaatIni }}" class="card_denda">
                <div class="image-container">
                    <div class="image-div">
                        <img src="{{ asset('/storage/image/sampul/' . ($denda->type == 0 ? $denda->transaksi->buku->sampul : $denda->buku->sampul)) }}" alt="Sampul">
                    </div>
                    <div class="badge-container">
                        <span class="animation-badge-container">
                            <span class="ping-pulse"></span>
                            <span class="ping-noanimate"></span>
                        </span>
                        {{ $denda->type == 0 ? "Telat {$denda->transaksi->telatHari} Hari" : "Buku {$denda->typeLabel}" }}
                    </div>
                </div>
                <div class="content-card-denda">
                    <div>
                        <h3 class="title-card">{{ $denda->type == 0 ? $denda->transaksi->buku->judul_buku : $denda->buku->judul_buku }}</h3>
                        <p class="deskripsi-card">{{ $denda->type == 0 ? $denda->transaksi->buku->kategori->nama_kategori : $denda->buku->kategori->nama_kategori }}</p>
                        <div class="info-card">
                            <div class="info-denda">
                                <p class="denda-label">Denda</p>
                                <p class="denda-value">{{ rupiahFormatter($denda->nominalSaatIni) }}</p>
                            </div>
                            <div class="info-date">
                                <p class="date-label">Total Buku</p>
                                <p class="date-value">{{ $denda->type == 0 ? $denda->transaksi->pinjamanSaatIni : $denda->total_buku }}</p>
                            </div>
                        </div>
                    </div>
                    <button class="bayar_denda_btn">
                        <span>Bayar Denda</span>
                    </button>
                </div>
            </div>
        @empty
            <p class="text-base font-semibold text-center col-span-full">Tidak Ada Data Denda</p>
        @endforelse

    </div>

@endsection

@section('modal')
    <div class="bgblur" style="z-index: 999 !important;"></div>
    <div class="modal-quantity">
        
        <!-- Header Modal -->
        <div class="header-modal-quantity">
            <h3>
                Laskar Pelangi
            </h3>
            <p>Masukkan jumlah nominal yang ingin dibayarkan</p>
        </div>

        <!-- Body Modal -->
        <div class="body-modal-quantity">
            <label for="quantity">
                Jumlah Pembayaran <span id="maximum">(MAX 11)</span>
            </label>
            <input type="number" id="quantity" min="1" placeholder="Contoh: 1000">
            <p class="text-sm text-red-500 mt-1 text-error-modal hidden">Error</p>
        </div>

        <!-- Footer Modal -->
        <div class="footer-modal-quantity">
            <button id="btn_kirim" class="btn_kirim">
                Bayar
            </button>
            <button id="btn_close">
                Batal
            </button>
        </div>
    </div>

    <script>
        const modal_quantity = document.querySelector('.modal-quantity');
        const bgblur = document.querySelector('.bgblur'); 
        const btn_close = document.querySelector('#btn_close');
        const text_error = document.querySelector('.text-error-modal');
        const inputQuantity = modal_quantity.querySelector('.body-modal-quantity input');
        let maximum_quant = 0;
        let id_denda = 0;

        document.querySelectorAll('.bayar_denda_btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const card = e.target.closest('.card_denda');
                const judul = card.dataset.judul;
                const maximum = card.dataset.max;
                const id = card.dataset.id;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#maximum').textContent = `(MAX : ${maximum})`;
                maximum_quant = Number(maximum);
                id_denda = id;
                

                bgblur.classList.add('active');
                modal_quantity.classList.add('active');
            });
        });

        function closeModal() {
            modal_quantity.classList.remove("active");
            setTimeout(() => {
                bgblur.classList.remove("active");
            }, 500);
        }

        btn_close.addEventListener('click', closeModal)
        window.addEventListener('click', (e) => {

            // kalau klik di DALAM modal → abaikan
            if (modal_quantity.contains(e.target)) return;

            // selain itu → tutup modal
            closeModal();
        });

        // document.querySelector('#btn_kirim').addEventListener('click', (e) => {
        //     e.preventDefault();
        //     text_error.classList.add('hidden');
        //     const value = Number(inputQuantity.value);
            
        //     if(value <= 0 || value == null || value == '') {
        //         text_error.innerHTML = 'harus diisi atau tidak sama dengan 0'
        //         text_error.classList.remove('hidden');
        //         return;
        //     } 

        //     if(value > maximum_quant) {
        //         text_error.innerHTML = 'tidak boleh lebih dari peminjaman'
        //         text_error.classList.remove('hidden');
        //         return;
        //     }

        //     const url = "{{ route('pengembalian_update') }}"
        //     const csrf_token = "{{ csrf_token() }}"
        //     fetch(url, {
        //         method: 'PUT',
        //         headers: {
        //             'Content-Type': 'aplication/json',
        //             'X-CSRF-TOKEN': csrf_token,
        //             'Accept': 'aplication/json'
        //         },
        //         body: JSON.stringify({
        //             jumlah_pengajuan: value,
        //             id_transaksi: id_transaksi,
        //         })
        //     })

        //     closeModal();
        //     window.location.reload();

        // })
        document.querySelector('#btn_kirim').addEventListener('click', (e) => {
            e.preventDefault();
            text_error.classList.add('hidden');
            const value = Number(inputQuantity.value);
            
            const form = document.createElement('form');
            form.action = "{{ route('pembayaran') }}";
            form.method = "get";
            form.style.display = 'none';

            const id_denda_input = document.createElement('input');
            id_denda_input.type = 'hidden';
            id_denda_input.name = 'id_denda';
            id_denda_input.value = id_denda;
            form.appendChild(id_denda_input);

            const nominal = document.createElement('input');
            nominal.type = 'hidden';
            nominal.name = 'nominal';
            nominal.value = value;
            form.appendChild(nominal);

            document.body.appendChild(form);
            form.submit();


        })
    </script>
@endsection