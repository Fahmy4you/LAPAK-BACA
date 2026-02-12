@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Detail Data Pinjaman
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Detail Data Pinjaman</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('transaksi_user') }}">Pinjaman</a></li>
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

    <div data-idbuku='{{ $transaksi->buku_id }}' data-judul='{{ $transaksi->buku->judul_buku }}' data-pengajuan='{{ $transaksi->jumlah_pengajuan }}' data-id='{{ $transaksi->id_transaksi }}' data-max='{{ $transaksi->total_pinjam - $transaksi->jumlah_dikembalikan }}' data-tglrevisi="{{ $transaksi->tanggal_revisi_pengembalian }}" class="card_transaksi space-y-4 text-[15px] min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm">
        <p class="font-medium text-gray-text">Buku Yang Dipinjam</p>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('buku.show', $transaksi->buku->id_buku) }}" class="group bg-gray-secondary transition cursor-pointer flex items-center rounded-lg shadow justify-center p-3 flex-col gap-3">
                <img src="{{ asset('storage/image/sampul/' . $transaksi->buku->sampul) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($transaksi->buku->judul_buku, 0, 17, '...') }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tanggal Pinjam</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $transaksi->tanggal_pinjam }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tanggal Kembali</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $transaksi->tanggal_kembali }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Pinjaman Awal</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $transaksi->total_pinjam }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Dikembalikan</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->jumlah_dikembalikan }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Pinjaman Saat Ini</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->pinjamanSaatIni }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Pengembalian</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->ajukan_pengembalian ? 'Diajukan' : 'Tidak Diajukan' }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Pengajuan</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->jumlah_pengajuan }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Revisi</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->ajukan_revisi_pengembalian ? 'Diajukan Revisi Tanggal Kembali' : 'Tidak Diajukan Revisi Tanggal Kembali' }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tanggal Revisi</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->tanggal_revisi_pengembalian ?? 'Tidak Diajukan Revisi Tanggal Kembali' }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Tgl. Dibuat</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold text-text">{{ $transaksi->created_at }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[140px_10px_1fr] gap-y-1">
            <span class="font-medium text-gray-text">Status</span>
            <span class="hidden sm:block">:</span>
            <span class="font-semibold">{{ $transaksi->status_label }}</span>
        </div>

        <div class="flex flex-wrap justify-end gap-5">
            @if($transaksi->status == 1)
                 @if($transaksi->ajukan_pengembalian)
                    <form action="{{ route('batalkan_pengajuan', ['id' => $transaksi->id_transaksi]) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <button type="submit" id="btn-delete" data-pesan="Apakah anda yakin ingin membatalkan pengajuan" class="btn-danger-detail w-full mt-4 justify-center">Batalkan Pengajuan</button>
                    </form>
                @endif
                <button type="button" class="btn-detail {{ $transaksi->ajukan_pengembalian ? 'bg-green-500 hover:bg-green-600' : 'bg-blue-500 hover:bg-blue-600' }} pengembalian_btn mt-4 justify-center">{{ $transaksi->ajukan_pengembalian ? 'Edit Pengajuan' : 'Ajukan Pengembalian' }}</button>
                @if($transaksi->ajukan_revisi_pengembalian)
                    <form action="{{ route('batalkan_revisi_tgl', ['id' => $transaksi->id_transaksi]) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <button type="submit" id="btn-delete" data-pesan="Apakah anda yakin ingin membatalkan revisi" class="btn-danger-detail w-full mt-4 justify-center">Batalkan Revisi</button>
                    </form>
                @endif
                <button type="button" class="btn-detail {{ $transaksi->ajukan_revisi_pengembalian ? 'bg-blue-500 hover:bg-blue-600' : 'bg-orange-500 hover:bg-orange-600' }} revisi_btn mt-4 justify-center">{{ $transaksi->ajukan_revisi_pengembalian ? 'Edit Revisi' : 'Revisi Tanggal Kembali' }}</button>
                <button type="button" class="btn-detail bg-red-500 hover:bg-red-600 lapor_btn mt-4 justify-center">Lapor</button>
                <form action="{{ route('download_qr', ['type' => 'transaksi','id' => $transaksi->id_transaksi]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-detail bg-blue mt-4 justify-center"><i class="bx bx-qr-scan icon"></i> QR</button>
                </form>
            @else
                <form action="{{ route('hapus_transaksi', ['id' => $transaksi->id_transaksi]) }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah anda yakin ingin menghapus transaksi" class="btn-danger-detail w-full mt-4 justify-center">{{ $transaksi->status == 0 ? 'Batalkan Transaksi' : 'Hapus Riwayat' }}</button>
                </form>
            @endif
        </div>
    </div>

@endsection

@section('modal')
    <div class="bgblur" style="z-index: 999 !important;"></div>
    <div class="modal-quantity" id="modal-quantity">
        
        <!-- Header Modal -->
        <div class="header-modal-quantity">
            <h3>
                Laskar Pelangi
            </h3>
            <p id="desk">Masukkan jumlah buku yang ingin dikembalikan.</p>
        </div>

        <!-- Body Modal -->
        <div class="body-modal-quantity">
            <label for="quantity" id="maximum">
                Jumlah Pengembalian (MAX 11)
            </label>
            <input type="number" id="quantity" min="1" placeholder="Contoh: 1">
            
            <select id="laporan" class="mt-3">
                <option value="0" class="bg-background">Buku Rusak</option>
                <option value="1" class="bg-background">Buku Hilang</option>
            </select>
            <p class="text-sm text-red-500 mt-1 text-error-modal hidden">Error</p>
        </div>

        <!-- Footer Modal -->
        <div class="footer-modal-quantity">
            <button id="btn_kirim_kembalikan" class="btn_kirim">
                Kembalikan
            </button>
            <button id="btn_kirim_revisi" class="btn_kirim">
                Revisi
            </button>
            <button id="btn_kirim_lapor" class="btn_kirim">
                Lapor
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
        const btn_kirim_kembalikan = modal_quantity.querySelector('#btn_kirim_kembalikan');
        const btn_kirim_revisi = modal_quantity.querySelector('#btn_kirim_revisi');
        const btn_kirim_lapor = modal_quantity.querySelector('#btn_kirim_lapor');
        const laporanSelect = modal_quantity.querySelector('#laporan');

        const d = new Date();
        d.setDate(d.getDate() + 1);
        const tomorrow = d.toLocaleDateString('en-CA');
        let maximum_quant = 0;
        let id_transaksi = 0;
        let id_buku = 0;

        document.querySelectorAll('.pengembalian_btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                btn_kirim_kembalikan.style.display = 'block';
                btn_kirim_revisi.style.display = 'none';
                btn_kirim_lapor.style.display = 'none';
                laporanSelect.style.display = 'none';
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const card = e.target.closest('.card_transaksi');
                const judul = card.dataset.judul;
                const maximum = card.dataset.max;
                const id = card.dataset.id;
                const pengajuan = card.dataset.pengajuan;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#desk').textContent = `Masukkan jumlah buku yang ingin dikembalikan`;
                modal_quantity.querySelector('#maximum').textContent = `Jumlah Pengembalian (MAX : ${maximum})`;
                maximum_quant = Number(maximum);
                id_transaksi = id;
                inputQuantity.type = 'number';
                inputQuantity.value = pengajuan;
                inputQuantity.placeholder = 'Jumlah buku yang diajukan'
                inputQuantity.min = 1;
                

                bgblur.classList.add('active');
                modal_quantity.classList.add('active');
            });
        });

        document.querySelectorAll('.revisi_btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                btn_kirim_kembalikan.style.display = 'none';
                btn_kirim_revisi.style.display = 'block';
                btn_kirim_lapor.style.display = 'none';
                laporanSelect.style.display = 'none';
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const card = e.target.closest('.card_transaksi');
                const judul = card.dataset.judul;
                const id = card.dataset.id;
                const tglrevisi = card.dataset.tglrevisi;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#desk').textContent = `Masukkan tanggal revisi yang akan diajukan`;
                modal_quantity.querySelector('#maximum').textContent = `Tanggal Revisi Kembali (MIN : ${tomorrow})`;
                id_transaksi = id;
                inputQuantity.type = 'date';
                inputQuantity.value = tglrevisi;
                inputQuantity.min = tomorrow;
                inputQuantity.placeholder = 'Tanggal revisi'
                

                bgblur.classList.add('active');
                modal_quantity.classList.add('active');
            });
        });

        document.querySelectorAll('.lapor_btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                btn_kirim_kembalikan.style.display = 'none';
                btn_kirim_revisi.style.display = 'none';
                btn_kirim_lapor.style.display = 'block';
                laporanSelect.style.display = 'block';
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const card = e.target.closest('.card_transaksi');
                const judul = card.dataset.judul;
                const maximum = card.dataset.max;
                const id = card.dataset.id;
                const idbuku = card.dataset.idbuku;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#desk').textContent = `Masukkan jumlah buku dan pilih laporanmu`;
                modal_quantity.querySelector('#maximum').textContent = `Jumlah buku (MAX : ${maximum})`;
                maximum_quant = Number(maximum);
                id_transaksi = id;
                id_buku = idbuku;
                inputQuantity.type = 'number';
                inputQuantity.placeholder = 'Jumlah buku yang dilaporkan';
                inputQuantity.value = 0;
                inputQuantity.min = 1;
                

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

        btn_kirim_kembalikan.addEventListener('click', (e) => {
            e.preventDefault();
            text_error.classList.add('hidden');
            const value = Number(inputQuantity.value);
            
            if(value <= 0 || value == null || value == '') {
                text_error.innerHTML = 'harus diisi atau tidak sama dengan 0'
                text_error.classList.remove('hidden');
                return;
            } 

            if(value > maximum_quant) {
                text_error.innerHTML = 'tidak boleh lebih dari peminjaman'
                text_error.classList.remove('hidden');
                return;
            }

            const url = "{{ route('pengembalian_update') }}"
            const csrf_token = "{{ csrf_token() }}"
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    jumlah_pengajuan: value,
                    id_transaksi: id_transaksi,
                })
            })

            closeModal();
            window.location.reload();

        })

        btn_kirim_revisi.addEventListener('click', (e) => {
            e.preventDefault();
            text_error.classList.add('hidden');
            const value = inputQuantity.value;
            
            if(value == null || value == '') {
                text_error.innerHTML = 'harus diisi'
                text_error.classList.remove('hidden');
                return;
            }

            const url = "{{ route('revisi_tgl') }}"
            const csrf_token = "{{ csrf_token() }}"
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    revisi_tgl: value,
                    id_transaksi: id_transaksi,
                })
            })

            closeModal();
            window.location.reload();

        })

        btn_kirim_lapor.addEventListener('click', (e) => {
            e.preventDefault();
            text_error.classList.add('hidden');
            const value = Number(inputQuantity.value);
            
            if(value <= 0 || value == null || value == '') {
                text_error.innerHTML = 'harus diisi atau tidak sama dengan 0'
                text_error.classList.remove('hidden');
                return;
            } 

            if(value > maximum_quant) {
                text_error.innerHTML = 'tidak boleh lebih dari peminjaman'
                text_error.classList.remove('hidden');
                return;
            }

            const url = "{{ route('buat_laporan') }}"
            const csrf_token = "{{ csrf_token() }}"
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    buku_id: id_buku,
                    transaksi_id: id_transaksi,
                    type: laporanSelect.value,
                    total_buku: value
                })
            })

            closeModal();
            window.location.reload();

        })

    </script>
@endsection