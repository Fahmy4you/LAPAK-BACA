@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Detail Data Denda
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Detail Data Denda</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('denda.index') }}">Denda</a></li>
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
        <p class="font-medium text-gray-text">Buku Yang Dipinjam</p>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('buku.show', $denda->type == 0 ? $denda->transaksi->buku->id_buku : $denda->buku->id_buku) }}" class="group bg-gray-secondary transition cursor-pointer flex items-center rounded-lg shadow justify-center p-3 flex-col gap-3">
                <img src="{{ asset('storage/image/sampul/' . ($denda->type == 0 ? $denda->transaksi->buku->sampul : $denda->buku->sampul)) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($denda->type == 0 ? $denda->transaksi->buku->judul_buku : $denda->buku->judul_buku, 0, 17, '...') }}</span>
            </a>
        </div>

        <p class="font-medium text-gray-text">Pengguna Yang Meminjam</p>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('user.show', $denda->user->id_user) }}" class="group flex gap-1.5 items-center bg-gray-secondary transition rounded-full px-2.5 py-1 cursor-pointer">
                <img src="{{ $denda->user->profil ? asset('storage/image/profil/' . $denda->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $denda->user->nama) . '&background=random&length=2'}}" class="size-6 rounded-full object-cover" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($denda->user->nama, 0, 8, '...') }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tipe</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">Buku {{ $denda->typeLabel }}</span>
        </div>

        @if($denda->type == 0)
            <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
                <span class="font-medium text-gray-text">Telat (Hari)</span>
                <span class="hidden sm:block">:</span>
                <span class="font-semibold text-text">{{ $denda->transaksi->telatHari }} Hari</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
                <span class="font-medium text-gray-text">Pinjaman Awal</span>
                <span class="hidden sm:block">:</span>
                <span class="font-semibold text-text">{{ $denda->transaksi->total_pinjam }} Buku</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
                <span class="font-medium text-gray-text">Sedang Dipinjam</span>
                <span class="hidden sm:block">:</span>
                <span class="font-semibold text-text">{{ $denda->transaksi->pinjamanSaatIni }} Buku</span>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
                <span class="font-medium text-gray-text">Total Buku</span>
                <span class="hidden sm:block">:</span>
                <span class="font-semibold text-text">{{ $denda->total_buku }} Buku</span>
            </div>

        @endif

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Nominal Awal</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ rupiahShort($denda->nominal) }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Dibayarkan</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ rupiahShort($denda->nominal_bayar) }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Nominal Saat Ini</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $denda->nominal == $denda->nominal_bayar ? 'Lunas' : rupiahShort($denda->nominalSaatIni) }}</span>
        </div>

        <div class="flex justify-end gap-3">
            @if($denda->nominal == $denda->nominal_bayar)
                <form action="{{ route('denda.destroy', $denda) }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                        <i class='bx bxs-trash' ></i> Hapus
                    </button>
                </form>
            @else
                <form action="{{ route('denda.destroy', $denda) }}" class="form-kembali" method="POST"data-judul="Bayar Denda {{ $denda->user->username }}" data-max="{{ $denda->nominalSaatIni }}" data-id="{{ $denda->id_denda }}">
                    <button type="submit" id="btn-bayar" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" class="btn-detail bg-green-500 hover:bg-green-600">
                        <i class='bx bxs-dollar-circle'></i> Bayar
                    </button>
                </form>

                @if($denda->type != 0) 
                    <a href="{{ route('denda.edit', $denda) }}" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                        <i class='bx bxs-pencil' ></i> Edit
                    </a>
                @endif
            @endif
            
        </div>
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
            <button id="btn_kirim">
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

        document.querySelectorAll('#btn-bayar').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const form = e.target.closest('.form-kembali');
                const judul = form.dataset.judul;
                const maximum = form.dataset.max;
                const id = form.dataset.id;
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

        document.querySelector('#btn_kirim').addEventListener('click', (e) => {
            e.preventDefault();
            text_error.classList.add('hidden');
            const value = Number(inputQuantity.value);
            
            if(value <= 0 || value == null || value == '') {
                text_error.innerHTML = 'harus diisi atau tidak sama dengan 0'
                text_error.classList.remove('hidden');
                return;
            } 

            if(value > maximum_quant) {
                text_error.innerHTML = 'tidak boleh lebih dari nominal saat ini'
                text_error.classList.remove('hidden');
                return;
            }

            let url = "{{ route('bayar_denda', ['id' => '__ID__']) }}"
            url = url.replace('__ID__', id_denda)
            const csrf_token = "{{ csrf_token() }}"
            console.log(url);
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    nominal: value,
                })
            })

            closeModal();
            window.location.reload();

        })
    </script>
@endsection