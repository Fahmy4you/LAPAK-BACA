@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Detail Data Transaksi
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Detail Data Transaksi</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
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
            <a href="{{ route('buku.show', $transaksi->buku->id_buku) }}" class="group bg-gray-secondary transition cursor-pointer flex items-center rounded-lg shadow justify-center p-3 flex-col gap-3">
                <img src="{{ asset('storage/image/sampul/' . $transaksi->buku->sampul) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($transaksi->buku->judul_buku, 0, 17, '...') }}</span>
            </a>
        </div>

        <p class="font-medium text-gray-text">Pengguna Yang Meminjam</p>
        <div class="flex flex-wrap mt-2 gap-3">
            <a href="{{ route('user.show', $transaksi->user->id_user) }}" class="group flex gap-1.5 items-center bg-gray-secondary transition rounded-full px-2.5 py-1 cursor-pointer">
                <img src="{{ $transaksi->user->profil ? asset('storage/image/profil/' . $transaksi->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $transaksi->user->nama) . '&background=random&length=2'}}" class="size-6 rounded-full object-cover" alt="">
                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($transaksi->user->nama, 0, 8, '...') }}</span>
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

        <div class="flex justify-end gap-3">
            @if($transaksi->status == 0) 
                <a href="{{ route('transaksi.edit', $transaksi) }}" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                    <i class='bx bxs-pencil' ></i> Edit
                </a>
            @endif

            @if($transaksi->status != 1) 
                <form action="{{ route('transaksi.destroy', $transaksi) }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                        <i class='bx bxs-trash' ></i> Hapus
                    </button>
                </form>
            @endif

            @if($transaksi->status == 0)
                <form action="{{ route('edit_status_transaksi', ['id' => $transaksi->id_transaksi, 'status' => 'disetujui']) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Mensetujui Data Ini ?" class="rounded-lg bg-green-500 px-5 py-2 text-sm font-medium text-white hover:bg-green-600 flex items-center gap-2">
                        <i class='bx bx-check' ></i> Setuju
                    </button>
                </form>

                <form action="{{ route('edit_status_transaksi', ['id' => $transaksi->id_transaksi, 'status' => 'ditolak']) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Menolak Data Ini ?" class="rounded-lg bg-red-500 px-5 py-2 text-sm font-medium text-white hover:bg-red-600 flex items-center gap-2">
                        <i class='bx bx-x' ></i> Tolak
                    </button>
                </form>

            @elseif($transaksi->status == 1)
                <form data-judul="{{ $transaksi->buku->judul_buku }}" data-max="{{ $transaksi->pinjamanSaatIni }}" data-id="{{ $transaksi->id_transaksi }}" data-ispengajuan='false' class="form-kembali">
                    <button type="submit" id="btn-kembalikan" class="rounded-lg bg-green-500 px-5 py-2 text-sm font-medium text-white hover:bg-green-600 flex items-center gap-2">
                        <i class='bx bx-check' ></i> Sudah Dikembalikan
                    </button>
                </form>

            @elseif($transaksi->status == 3)
                <form action="{{ route('edit_status_transaksi', ['id' => $transaksi->id_transaksi, 'status' => 'dipulihkan']) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <button type="submit" id="btn-delete" data-pesan="Apakah Anda Yakin Ingin Memulihkan ?" class="rounded-lg bg-yellow-500 px-5 py-2 text-sm font-medium text-white hover:bg-yellow-600 flex items-center gap-2">
                        <i class='bx bx-revision' ></i> Pulihkan
                    </button>
                </form>
            @endif

            @if($transaksi->ajukan_pengembalian)
                <form data-judul="{{ $transaksi->buku->judul_buku }}" data-max="{{ $transaksi->jumlah_pengajuan }}" data-id="{{ $transaksi->id_transaksi }}" data-ispengajuan='true' class="form-kembali">
                    <button type="submit" id="btn-kembalikan" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                        <i class='bx bx-check' ></i> Terima Pengajuan
                    </button>
                </form>
            @endif

            @if($transaksi->ajukan_revisi_pengembalian)
                <form data-judul="{{ $transaksi->buku->judul_buku }}" data-id="{{ $transaksi->id_transaksi }}" data-tglrevisi="{{ $transaksi->tanggal_revisi_pengembalian }}" class="form-kembali">
                    <button type="submit" id="btn-revisi" class="rounded-lg bg-orange-500 px-5 py-2 text-sm font-medium text-white hover:bg-orange-600 flex items-center gap-2">
                        <i class='bx bx-check' ></i> Terima Revisi
                    </button>
                </form>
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
            <p id="desk">Masukkan jumlah buku yang ingin dikembalikan.</p>
        </div>

        <!-- Body Modal -->
        <div class="body-modal-quantity">
            <label for="quantity" id="maximum">
                Jumlah Pengembalian (MAX 11)
            </label>
            <input type="number" id="quantity" min="1" placeholder="Contoh: 1">
            <p class="text-sm text-red-500 mt-1 text-error-modal hidden">Error</p>
        </div>

        <!-- Footer Modal -->
        <div class="footer-modal-quantity">
            <button id="btn_kirim" class="btn_kirim">
                Kembalikan
            </button>
            <button id="btn_kirim_revisi" class="btn_kirim">
                Revisi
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
        const btn_kirim = modal_quantity.querySelector('#btn_kirim');
        const btn_kirim_revisi = modal_quantity.querySelector('#btn_kirim_revisi');

        const d = new Date();
        d.setDate(d.getDate() + 1);
        const tomorrow = d.toLocaleDateString('en-CA');
        let maximum_quant = 0;
        let id_transaksi = 0;
        let is_pengajuan = false;

        document.querySelectorAll('#btn-kembalikan').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                btn_kirim.style.display = 'block';
                btn_kirim_revisi.style.display = 'none';

                text_error.classList.add('hidden');
                const form = e.target.closest('.form-kembali');
                const judul = form.dataset.judul;
                const maximum = form.dataset.max;
                const id = form.dataset.id;
                is_pengajuan = form.dataset.ispengajuan;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#desk').textContent = "Masukkan jumlah buku yang ingin dikembalikan.";
                modal_quantity.querySelector('#maximum').textContent = `Jumlah Pengembalian (MAX : ${maximum})`;
                maximum_quant = Number(maximum);
                id_transaksi = id;
                inputQuantity.type = "number";
                inputQuantity.value = 0;
                inputQuantity.min = 1;
                

                bgblur.classList.add('active');
                modal_quantity.classList.add('active');
            });
        });

        document.querySelectorAll('#btn-revisi').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                btn_kirim.style.display = 'none';
                btn_kirim_revisi.style.display = 'block';

                text_error.classList.add('hidden');
                const form = e.target.closest('.form-kembali');
                const judul = form.dataset.judul;
                const id = form.dataset.id;
                const tglrevisi = form.dataset.tglrevisi;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                modal_quantity.querySelector('#desk').textContent = `Masukkan tanggal revisi yang akan diajukan`;
                modal_quantity.querySelector('#maximum').textContent = `Tanggal Revisi Kembali (MIN : ${tomorrow})`;
                id_transaksi = id;
                inputQuantity.type = "date";
                inputQuantity.min = tomorrow;
                inputQuantity.value = tglrevisi;
                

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
                text_error.innerHTML = 'tidak boleh lebih dari pengajuan'
                text_error.classList.remove('hidden');
                return;
            }

            let url = "{{ route('edit_status_transaksi', ['id' => '__ID__', 'status' => 'dikembalikan']) }}"
            url = url.replace('__ID__', id_transaksi)
            const csrf_token = "{{ csrf_token() }}"
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    is_pengajuan: is_pengajuan == 'true' ? true : false,
                    jumlah_kembali: value,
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

            const url = "{{ route('terima_revisi_tanggal_kembali') }}"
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
    </script>
@endsection