@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Data Denda Pengguna
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Data Denda Pengguna</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Denda</a></li>
            </ul>
        </div>

        <div class="flex items-center gap-x-3">
            <form action="{{ route('denda_refresh') }}" method="POST">
                @method('PUT')
                @csrf 
                <button type="submit" class="btn-plus"> <i class='bx bx-refresh' ></i> Hitung</button>
            </form>
            <a href="{{ route('denda.create') }}" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah</a>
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

    <form action="" method="GET" class="flex justify-end items-end min-[600px]:items-center flex-col min-[600px]:flex-row gap-2 mt-5">
        <!-- Search -->
        <div class="flex items-center w-full max-w-[400px] h-[40px] border rounded-lg overflow-hidden">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data sesuai ID, Username..." class="flex-1 h-full px-3 text-[15px] border-0 outline-0 placeholder:text-gray-text"/>

            <button class="w-[50px] h-full bg-blue text-text-white focus:ring-2 focus:ring-blue">
                <i class="bx bx-search text-lg"></i>
            </button>
        </div>


        <!-- Order By -->
        <select name="order" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue">
            <option class="bg-background" value="newest" {{ request('order') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option class="bg-background" value="oldest" {{ request('order') == 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>

        <select name="pelunasan" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue">
            <option class="bg-background" value="semua" {{ request('pelunasan') == 'semua' ? 'selected' : '' }}>Semua</option>
            <option class="bg-background" value="lunas" {{ request('pelunasan') == 'lunas' ? 'selected' : '' }}>Lunas</option>
            <option class="bg-background" value="belum_lunas" {{ request('pelunasan') == 'belum_lunas' ? 'selected' : '' }}>Belum</option>
        </select>

        <select name="type" onchange="this.form.submit()" class="px-4 h-[40px] text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue">
            <option class="bg-background" value="semua" {{ request('type') == 'semua' ? 'selected' : '' }}>Semua</option>
            <option class="bg-background" value="telat" {{ request('type') == 'telat' ? 'selected' : '' }}>Telat</option>
            <option class="bg-background" value="rusak" {{ request('type') == 'rusak' ? 'selected' : '' }}>Rusak</option>
            <option class="bg-background" value="hilang" {{ request('type') == 'hilang' ? 'selected' : '' }}>Hilang</option>
        </select>
    </form>


    <div class="overflow-x-auto rounded-xl border mt-3 border-gray-secondary shadow-sm">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-background-secondary text-gray-text">
                <tr>
                    <th class="px-4 py-3 text-center font-semibold">Buku</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[650px]:table-cell">User</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[520px]:table-cell">Denda</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[1200px]:table-cell">Tipe</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-secondary bg-background">
                @forelse ($denda as $denda)
                    <tr class="hover:bg-background-secondary">
                        <td class="px-4 py-3">
                            <a href="{{ route('buku.show', $denda->type == 0 ? $denda->transaksi->buku->id_buku : $denda->buku->id_buku) }}" class="group transition cursor-pointer flex items-center rounded-lg justify-center p-3 flex-col gap-3">
                                <img src="{{ asset('storage/image/sampul/' . ($denda->type == 0 ? $denda->transaksi->buku->sampul : $denda->buku->sampul)) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($denda->type == 0 ? $denda->transaksi->buku->judul_buku : $denda->buku->judul_buku, 0, 17, '...') }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-3 font-medium hidden min-[650px]:table-cell">
                            <a href="{{ route('user.show', $denda->user->id_user) }}" class="group flex flex-col gap-1.5 items-center transition rounded-full px-2.5 py-1 cursor-pointer">
                                <img src="{{ $denda->user->profil ? asset('storage/image/profil/' . $denda->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $denda->user->nama) . '&background=random&length=2'}}" class="size-12 rounded-full object-cover" alt="">
                                <span class="text-sm font-semibold group-hover:underline transition">{{ mb_strimwidth($denda->user->nama, 0, 8, '...') }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[520px]:table-cell">{{ $denda->nominal == $denda->nominal_bayar ? 'Lunas' : rupiahShort($denda->nominalSaatIni) }}</td>
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[1200px]:table-cell">Buku {{ $denda->typeLabel }}</td>
                        <td class="px-4 py-3 align-middle">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('denda.show', $denda->id_denda) }}"
                                    class="inline-flex btn-primary-table">
                                    <i class='bx bxs-info-circle'></i> Info
                                </a>

                                @if($denda->nominal == $denda->nominal_bayar)
                                    <form action="{{ route('denda.destroy', ['denda' => $denda]) }}" class="hidden min-[900px]:block" method="POST">
                                        @method('DELETE')
                                        @csrf
                                        <button data-pesan="Apakah Anda Yakin Ingin Hapus Data Ini ?" id="btn-delete" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1 text-xs text-white hover:bg-red-600">
                                        <i class='bx bxs-trash'></i> Hapus
                                        </button>
                                    </form>
                                @else 
                                    <form class="hidden min-[900px]:block form-kembali" method="POST" data-judul="Bayar Denda {{ $denda->user->username }}" data-max="{{ $denda->nominalSaatIni }}" data-id="{{ $denda->id_denda }}">
                                        <button id="btn-bayar" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-green-500 px-3 py-1 text-xs text-white hover:bg-green-600">
                                            <i class='bx bxs-dollar-circle'></i> Bayar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="py-3 font-semibold text-center">
                            Data denda Kosong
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