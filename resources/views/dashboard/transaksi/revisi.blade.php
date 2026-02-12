@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Revisi Tanggal Pinjam Transaksi Data 
@endsection

@section('container')
  <div class="title-container">
      <div>
          <h1 class="title">Revisi Tanggal Pinjam Transaksi Data</h1>
          <ul class="breadcrumbs">
              <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="divider">/</li>
              <li><a href="#" class="active">Revisi</a></li>
          </ul>
      </div>

      {{-- <a href="{{ route('transaksi.create') }}" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah Data</a> --}}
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
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data sesuai ID Transaksi, Judul Buku, Kode Buku, Nama, Username..." class="flex-1 h-full px-3 text-[15px] border-0 outline-0 placeholder:text-gray-text"/>

            <button class="w-[50px] h-full bg-blue text-text-white focus:ring-2 focus:ring-blue">
                <i class="bx bx-search text-lg"></i>
            </button>
        </div>


        <!-- Order By -->
        <select name="order" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue">
            <option class="bg-background" value="newest" {{ request('order') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option class="bg-background" value="oldest" {{ request('order') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>
    </form>


    <div class="overflow-x-auto rounded-xl border mt-3 border-gray-secondary shadow-sm">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-background-secondary text-gray-text">
                <tr>
                    <th class="px-4 py-3 text-center font-semibold">Buku</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[480px]:table-cell">User</th>
                    <th class="px-4 py-3 text-center font-semibold">Revisi</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[1200px]:table-cell">Tgl. Pinjam</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[1200px]:table-cell">Tgl. Kembali</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-secondary bg-background">
                @forelse ($transaksi as $transaksi)
                    <tr class="hover:bg-background-secondary">
                        <td class="px-4 py-3">
                            <a href="{{ route('buku.show', $transaksi->buku->id_buku) }}" class="group transition cursor-pointer flex items-center rounded-lg justify-center p-3 flex-col gap-3">
                                <img src="{{ asset('storage/image/sampul/' . $transaksi->buku->sampul) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($transaksi->buku->judul_buku, 0, 17, '...') }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-3 font-medium hidden min-[480px]:table-cell">
                            <a href="{{ route('user.show', $transaksi->user->id_user) }}" class="group flex flex-col gap-1.5 items-center transition rounded-full px-2.5 py-1 cursor-pointer">
                                <img src="{{ $transaksi->user->profil ? asset('storage/image/profil/' . $transaksi->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $transaksi->user->nama) . '&background=random&length=2'}}" class="size-12 rounded-full object-cover" alt="">
                                <span class="text-sm font-semibold group-hover:underline transition">{{ mb_strimwidth($transaksi->user->nama, 0, 8, '...') }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-3 text-center font-medium text-sm">{{ $transaksi->tanggal_revisi_pengembalian }}</td>
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[1200px]:table-cell">{{ $transaksi->tanggal_pinjam }}</td>
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[1200px]:table-cell">{{ $transaksi->tanggal_kembali }}</td>
                        <td class="px-4 py-3 align-middle">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('transaksi.show', $transaksi->id_transaksi) }}"
                                    class="inline-flex btn-primary-table">
                                    <i class='bx bxs-info-circle'></i> Info
                                </a>
                                <form class="hidden min-[900px]:block form-kembali" method="POST" data-judul="{{ $transaksi->buku->judul_buku }}" data-id="{{ $transaksi->id_transaksi }}" data-tglrevisi="{{ $transaksi->tanggal_revisi_pengembalian }}">
                                    <button id="btn-revisi" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-green-500 px-3 py-1 text-xs text-white hover:bg-green-600">
                                    <i class='bx bx-check'></i> Terima Revisi
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="py-3 font-semibold text-center">
                            Data Transaksi Kosong
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
        const btn_kirim_revisi = modal_quantity.querySelector('#btn_kirim_revisi');

        const d = new Date();
        d.setDate(d.getDate() + 1);
        const tomorrow = d.toLocaleDateString('en-CA');
        let maximum_quant = 0;
        let id_transaksi = 0;
        let is_pengajuan = false;

        document.querySelectorAll('#btn-revisi').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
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