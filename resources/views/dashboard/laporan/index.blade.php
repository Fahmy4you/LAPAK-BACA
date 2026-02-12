@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Data Laporanku
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">{{ $user_page ? 'Data Laporanku' : 'Terima Ajuan Laporan' }}</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">{{ $user_page ? 'Laporanku' : 'Laporan' }}</a></li>
            </ul>
        </div>

        @if($user_page)
            <a href="{{ route('laporanku.create') }}" class="btn-plus"> <i class='bx bx-plus' ></i>Buat Laporan</a>
        @endif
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
    </form>


    <div class="overflow-x-auto rounded-xl border mt-3 border-gray-secondary shadow-sm">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-background-secondary text-gray-text">
                <tr>
                    <th class="px-4 py-3 text-center font-semibold">Buku</th>
                    @if(!$user_page)
                        <th class="px-4 py-3 text-center font-semibold hidden min-[650px]:table-cell">User</th>
                    @endif
                    <th class="px-4 py-3 text-center font-semibold hidden min-[520px]:table-cell">Total</th>
                    <th class="px-4 py-3 text-center font-semibold hidden min-[1200px]:table-cell">Tipe</th>
                    <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-secondary bg-background">
                @forelse ($laporan as $laporan)
                    <tr class="hover:bg-background-secondary">
                        <td class="px-4 py-3">
                            <a href="{{ route('buku.show', $laporan->buku->id_buku) }}" class="group transition cursor-pointer flex items-center rounded-lg justify-center p-3 flex-col gap-3">
                                <img src="{{ asset('storage/image/sampul/' . ($laporan->buku->sampul)) }}" class="w-[100px] h-[125px] object-cover rounded" alt="">
                                <span class="text-xs font-semibold group-hover:underline transition">{{ mb_strimwidth($laporan->buku->judul_buku, 0, 17, '...') }}</span>
                            </a>
                        </td>
                        @if(!$user_page)
                            <td class="px-4 py-3 font-medium hidden min-[650px]:table-cell">
                                <a href="{{ route('user.show', $laporan->user->id_user) }}" class="group flex flex-col gap-1.5 items-center transition rounded-full px-2.5 py-1 cursor-pointer">
                                    <img src="{{ $laporan->user->profil ? asset('storage/image/profil/' . $laporan->user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $laporan->user->nama) . '&background=random&length=2'}}" class="size-12 rounded-full object-cover" alt="">
                                    <span class="text-sm font-semibold group-hover:underline transition">{{ mb_strimwidth($laporan->user->nama, 0, 8, '...') }}</span>
                                </a>
                            </td>
                        @endif
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[520px]:table-cell">{{ $laporan->total_buku }} Buku</td>
                        <td class="px-4 py-3 text-center font-medium text-sm hidden min-[1200px]:table-cell">Buku {{ $laporan->typeLabel }}</td>
                        <td class="px-4 py-3 align-middle">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('laporanku.show', $laporan->id_laporan) }}" class="inline-flex btn-primary-table">
                                    <i class='bx bxs-info-circle'></i> Detail
                                </a>
                                @if($user_page)
                                    <a href="{{ route('laporanku.edit', $laporan->id_laporan) }}" class="hidden min-[1000px]:inline-flex btn-primary-table">
                                        <i class='bx bxs-pencil'></i> Edit
                                    </a>

                                    <form action="{{ route('laporanku.destroy', $laporan->id_laporan) }}" class="hidden min-[1000px]:block" method="POST">
                                        @method('DELETE')
                                        @csrf
                                        <button data-pesan="Apakah Anda Yakin Ingin Menghapus Data Ini ?" id="btn-delete" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-500 px-3 py-1 text-xs text-white hover:bg-red-600">
                                        <i class='bx bxs-trash'></i> Hapus
                                        </button>
                                    </form>
                                @else
                                    <form class="hidden min-[1000px]:block form-terima" method="POST" data-id="{{ $laporan->id_laporan }}" data-judul="Laporan {{ $laporan->buku->judul_buku }}">
                                        <button id="btn-terima" type="submit" class="inline-flex items-center gap-1 rounded-lg bg-orange-500 px-3 py-1 text-xs text-white hover:bg-orange-600">
                                            <i class='bx bx-check'></i> Terima Laporan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="py-3 font-semibold text-center">
                            Data laporan Kosong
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
            <p>Masukkan kriteria menerima laporan</p>
        </div>

        <!-- Body Modal -->
        <div class="body-modal-quantity">
            <label for="quantity">
                Denda Yang Diberikan
            </label>
            <input type="number" id="quantity" min="1" placeholder="Contoh: 1000">
            <p class="text-sm text-red-500 mt-1 text-error-modal hidden">Error</p>
        </div>

        <!-- Footer Modal -->
        <div class="footer-modal-quantity">
            <button id="btn_kirim" class="btn_kirim">
                Terima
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
        let id_laporan = 0;

        document.querySelectorAll('#btn-terima').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                text_error.classList.add('hidden');
                const form = e.target.closest('.form-terima');
                const judul = form.dataset.judul;
                const id = form.dataset.id;
                modal_quantity.querySelector('.header-modal-quantity h3').textContent = judul;
                id_laporan = id;
                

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
            
            if(value < 1000 || value == null || value == '') {
                text_error.innerHTML = 'harus diisi minimal 1000'
                text_error.classList.remove('hidden');
                return;
            }

            let url = "{{ route('terima_laporan') }}"
            const csrf_token = "{{ csrf_token() }}"
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    id_laporan: id_laporan,
                    nominal: value,
                })
            })

            closeModal();
            window.location.reload();

        })
    </script>
@endsection