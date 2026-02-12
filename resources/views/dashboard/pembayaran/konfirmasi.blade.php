<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapak Baca | Bayar Denda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Parisienne&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style type="text/css">
        body {
            background-color: var(--color-background);
            color: var(--color-text);
            font-family: var(--font-poppins);
            transition: all 0.3s ease;
        }

        h1, h2, h3 {
            font-family: "Fredoka", sans-serif;
        }

        a,button {
            @apply cursor-pointer;
        }
    </style>
</head>
<body class="min-h-screen">
    <x-light-dark-toggle></x-light-dark-toggle>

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

    <form action="{{ route('pembayaran_execute') }}" method="POST" class="mx-auto p-4 md:p-8 font-poppins">
        @method('POST')
        @csrf
        <div class="flex flex-col-reverse min-[1050px]:flex-row gap-8">
            
            <!-- KOLOM KIRI: FORM PEMBAYARAN & METODE -->
            <div class="w-full min-[1050px]:w-[65%] space-y-6">
                <!-- Detail Pengiriman -->
                <section class="bg-background-secondary p-6 rounded-2xl shadow-sm border border-gray-secondary">
                    <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-blue/20 text-blue flex items-center justify-center text-sm font-fredoka">1</span>
                        Informasi Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-text">Username</label>
                            <input type="hidden" name="nominal" value="{{ $nominal }}" readonly class="w-full p-3 rounded-xl border border-gray-secondary bg-background focus:ring-2 focus:ring-blue outline-none transition-all placeholder:text-gray-text/50">
                            <input type="text" value="{{ $denda->user->username }}" readonly class="w-full p-3 rounded-xl border border-gray-secondary bg-background focus:ring-2 focus:ring-blue outline-none transition-all placeholder:text-gray-text/50">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-text">ID Denda</label>
                            <input type="number" name="denda_id" value="{{ $denda->id_denda }}" readonly class="w-full p-3 rounded-xl border border-gray-secondary bg-background focus:ring-2 focus:ring-blue outline-none transition-all placeholder:text-gray-text/50">
                        </div>
                        {{-- <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-medium text-gray-text">Alamat Lengkap</label>
                            <textarea rows="3" placeholder="Jl. Nama Jalan, No. Rumah, Kecamatan, Kota" class="w-full p-3 rounded-xl border border-gray-secondary bg-background focus:ring-2 focus:ring-blue outline-none transition-all placeholder:text-gray-text/50"></textarea>
                        </div> --}}
                    </div>
                </section>

                <!-- Metode Pembayaran -->
                <section class="bg-background-secondary p-6 rounded-2xl shadow-sm border border-gray-secondary">
                    <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-blue/20 text-blue flex items-center justify-center text-sm font-fredoka">2</span>
                        Metode Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <!-- Transfer Bank -->
                        {{-- <label class="relative flex items-center p-4 rounded-xl border-2 border-blue bg-background cursor-pointer transition-all hover:ring-2 ring-blue/30 group">
                            <input type="radio" name="payment" value="bank" checked class="hidden">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue text-white rounded-lg flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-sm">Transfer Bank</p>
                                <p class="text-xs text-gray-text">BCA, Mandiri, BNI</p>
                            </div>
                            <div class="absolute right-4">
                                <div class="w-5 h-5 rounded-full border-2 border-blue flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 bg-blue rounded-full"></div>
                                </div>
                            </div>
                        </label> --}}
                        <label class="relative flex items-center p-4 rounded-xl border-2 border-blue bg-background cursor-pointer transition-all hover:ring-2 ring-blue/30 group">
                            <input type="radio" name="payment" value="gopay" checked class="hidden">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue text-white rounded-lg flex items-center justify-center shadow-lg">
                                <i class="bx bxs-wallet"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-sm">Gopay</p>
                                {{-- <p class="text-xs text-gray-text">BCA, Mandiri, BNI</p> --}}
                            </div>
                            <div class="absolute right-4">
                                <div class="w-5 h-5 rounded-full border-2 border-blue flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 bg-blue rounded-full"></div>
                                </div>
                            </div>
                        </label>

                        <!-- E-Wallet -->
                        <label class="relative flex items-center p-4 rounded-xl border-2 border-gray-secondary bg-background cursor-pointer transition-all hover:border-blue/50 group">
                            <input type="radio" name="payment" value="qris" class="hidden">
                            <div class="flex-shrink-0 w-10 h-10 bg-background-secondary text-blue rounded-lg flex items-center justify-center">
                                <i class="bx bx-qr-scan"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-sm">Qris</p>
                                {{-- <p class="text-xs text-gray-text">GoPay, QRis</p> --}}
                            </div>
                            <div class="absolute right-4 hidden">
                                <div class="w-5 h-5 rounded-full border-2 border-blue flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 bg-blue rounded-full"></div>
                                </div>
                            </div>
                        </label>
                    </div>
                </section>

                <!-- Tombol Aksi -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('list_denda') }}" type="submit" class="cursor-pointer w-full bg-gray-secondary hover:opacity-90 text-white font-fredoka text-lg py-4 rounded-2xl shadow-xl transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                        <i class='bx bx-left-arrow-alt'></i>
                        Kembali
                    </a>
                    <button id="btnBayar" type="submit" class="cursor-pointer w-full bg-blue hover:opacity-90 text-white font-fredoka text-lg py-4 rounded-2xl shadow-xl transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                        Bayar Sekarang
                        <i class='bx bx-right-arrow-alt'></i>
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: DETAIL BUKU & RINGKASAN -->
            <div class="w-full min-[1050px]:w-[35%] space-y-6">
                <section class="bg-background-secondary p-6 rounded-2xl shadow-sm border border-gray-secondary sticky top-8">
                    <h2 class="text-xl font-fredoka font-semibold mb-6">Ringkasan Pembayaran</h2>
                    
                    <!-- Detail Buku Card -->
                    <div class="flex gap-4 p-4 bg-background rounded-xl mb-6 border border-gray-secondary">
                        <div class="w-20 h-28 flex-shrink-0 bg-blue/10 rounded-lg overflow-hidden relative border border-blue/20">
                            <div class="absolute inset-0 flex items-center justify-center text-blue font-fredoka text-[10px] text-center opacity-60">
                                <img src="{{ asset('storage/image/sampul/' . ($denda->type == 0 ? $denda->transaksi->buku->sampul : $denda->buku->sampul)) }}" class="w-full h-full object-cover" alt="">
                            </div>
                        </div>
                        <div class="flex flex-col justify-center">
                            <h3 class="font-bold text-lg leading-tight">{{ mb_strimwidth($denda->type == 0 ? $denda->transaksi->buku->judul_buku : $denda->buku->judul_buku, 0, 27, '...') }}</h3>
                            <p class="text-sm text-gray-text mt-1 italic">{{ mb_strimwidth($denda->type == 0 ? $denda->transaksi->buku->penulis : $denda->buku->penulis, 0, 17, '...') }}</p>
                            <span class="mt-3 px-2 py-1 bg-blue/10 text-blue text-[10px] font-bold uppercase tracking-widest rounded w-fit">{{ mb_strimwidth($denda->type == 0 ? $denda->transaksi->buku->kategori->nama_kategori : $denda->buku->kategori->nama_kategori, 0, 17, '...') }}</span>
                        </div>
                    </div>

                    <!-- Perincian Harga -->
                    <div class="space-y-3 text-sm border-t border-gray-secondary pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-text">Pembayaran Denda</span>
                            <span class="font-medium">{{ rupiahFormatter($nominal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-text">Biaya Admin</span>
                            <span class="font-medium">Rp 5.000</span>
                        </div>
                        
                        <div class="pt-4 mt-2 border-t border-dashed border-gray-secondary flex justify-between items-end">
                            <span class="font-fredoka font-bold text-xl uppercase">Total</span>
                            <div class="text-right">
                                <span class="text-2xl font-black text-blue leading-none">{{ rupiahFormatter($total) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Alert -->
                    <div class="mt-6 p-4 bg-blue/5 border border-blue/20 rounded-xl">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-blue flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            <p class="text-[11px] text-gray-text leading-relaxed">Pastikan data sudah benar. Klik "Bayar Sekarang" untuk melanjutkan ke proses transaksi.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </form>

    <script>

        // Visual feedback metode pembayaran
        const paymentRadios = document.querySelectorAll('input[name="payment"]');
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                document.querySelectorAll('input[name="payment"]').forEach(r => {
                    const label = r.closest('label');
                    const iconContainer = label.querySelector('div:first-of-type');
                    const dot = label.querySelector('.absolute div');
                    
                    if(r.checked) {
                        label.classList.add('border-blue');
                        label.classList.remove('border-gray-secondary');
                        iconContainer.classList.add('bg-blue', 'text-white', 'shadow-lg');
                        iconContainer.classList.remove('bg-background-secondary', 'text-blue');
                        if(dot) label.querySelector('.absolute').classList.remove('hidden');
                    } else {
                        label.classList.remove('border-blue');
                        label.classList.add('border-gray-secondary');
                        iconContainer.classList.remove('bg-blue', 'text-white', 'shadow-lg');
                        iconContainer.classList.add('bg-background-secondary', 'text-blue');
                        const dotContainer = label.querySelector('.absolute');
                        if(dotContainer) dotContainer.classList.add('hidden');
                    }
                });
            });
        });

        // document.getElementById('btnBayar').addEventListener('click', () => {
        //     const selectedPayment = document.querySelector('input[name="payment"]:checked');

        //     if (!selectedPayment) {
        //         alert('Silakan pilih metode pembayaran');
        //         return;
        //     }

        //     const metode = selectedPayment.value;
            
        //     const urlExecute = "{{ route('pembayaran_execute') }}";
        //     const csrf_token = "{{ csrf_token() }}"
        //     fetch(urlExecute, {
        //         method: "POST",
        //         headers: {
        //             'Content-Type': 'aplication/json',
        //             'X-CSRF-TOKEN': csrf_token,
        //             'Accept': 'aplication/json'
        //         },
        //         body: JSON.stringify({
        //             username: "{{ auth()->user()->username }}",
        //             id_denda: 1,
        //             metode: metode
        //         })
        //     }).then(res => {
        //         const data = res.json()
        //         console.log(data)
        //     })
            
        // });


    </script>
</body>
</html>