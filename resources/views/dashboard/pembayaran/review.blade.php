<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LapakBaca | Review Pembayaran QRIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Parisienne&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style type="text/css">

        body {
            background-color: var(--color-background);
            color: var(--color-text);
            transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), color 0.4s ease;
            font-family: var(--font-poppins);
        }

        .glass-card {
            backdrop-filter: blur(12px);
            background-color: var(--color-background-secondary);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px dashed var(--color-gray-secondary);
        }

        .detail-row:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body class="min-h-screen p-4 md:p-12 flex items-center justify-center transition-colors duration-300">

    <!-- Theme Toggle -->
    <x-light-dark-toggle></x-light-dark-toggle>

    <main class="w-full max-w-6xl flex flex-col lg:flex-row gap-8 items-start justify-center">
        
        <!-- Left Column: Payment QR & Info List -->
        <section class="w-full lg:flex-1 flex flex-col gap-6">
            <div class="glass-card p-6 md:p-8 rounded-[2.5rem] border border-gray-secondary shadow-sm flex flex-col items-center">
                <!-- Header -->
                <div class="w-full flex justify-between items-center mb-8">
                    <h3 class="text-2xl text-text font-semibold">LapakBaca</h3>
                    <div class="bg-blue/10 px-4 py-1.5 rounded-full border border-blue/20">
                        <span id="countdown" class="text-blue font-bold text-sm md:text-base tabular-nums">15:00</span>
                    </div>
                </div>

                <!-- QR Area -->
                <div class="relative bg-white p-5 rounded-3xl shadow-sm mb-8">
                    <img src="{{ $pembayaran->action }}" alt="">
                </div>

                <!-- Transaction Details List -->
                <div class="w-full space-y-1">
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Username</span>
                        <span class="font-semibold text-sm">{{ $pembayaran->denda->user->username }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Payment Type</span>
                        <span class="font-semibold text-sm">{{ ucwords($pembayaran->type) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Tanggal Bayar</span>
                        <span class="font-semibold text-sm">{{ $pembayaran->created_at }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Tanggal Expired</span>
                        <span class="font-semibold text-sm text-blue">{{ $pembayaran->expired_time }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Denda ID</span>
                        <span class="font-semibold text-sm">{{ $pembayaran->denda_id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Kode Pembayaran</span>
                        <span class="font-semibold text-sm">{{ $pembayaran->kode_pembayaran }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-gray-text text-xs font-medium uppercase tracking-wider">Image Code</span>
                        <span class="font-semibold text-sm">{{ $pembayaran->action }}</span>
                    </div>
                    <div class="flex justify-between items-center py-4 mt-2 border-t-2 border-gray-secondary">
                        <span class="font-fredoka font-bold text-lg">Total Bayar</span>
                        <span class="font-fredoka font-bold text-2xl text-blue">{{ rupiahFormatter($pembayaran->nominal) }}</</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('pembayaran_list') }}" class="w-full py-4 flex items-center justify-center rounded-[2rem] bg-blue text-text-white font-bold text-lg shadow-lg shadow-blue/20 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                Kembali
            </a>
        </section>

        <!-- Right Column: Tutorial -->
        <section class="w-full lg:w-[400px] flex flex-col gap-6">
            <div class="glass-card p-8 rounded-[2.5rem] border border-gray-secondary shadow-sm h-full flex flex-col">
                <h3 class="font-fredoka text-2xl font-bold mb-8">Cara Bayar</h3>
                
                <div class="flex flex-col gap-8 flex-1">
                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 shrink-0 flex items-center justify-center bg-blue rounded-2xl text-text-white font-bold shadow-md shadow-blue/20 transition-transform group-hover:scale-110">1</div>
                        <div class="pt-1">
                            <p class="font-bold text-sm mb-1 uppercase tracking-tight">Pindai Kode</p>
                            <p class="text-gray-text text-xs leading-relaxed">Gunakan fitur Scan pada m-Banking (BCA, Mandiri, BRI) atau E-Wallet (OVO, Dana, GoPay).</p>
                        </div>
                    </div>

                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 shrink-0 flex items-center justify-center bg-blue rounded-2xl text-text-white font-bold shadow-md shadow-blue/20 transition-transform group-hover:scale-110">2</div>
                        <div class="pt-1">
                            <p class="font-bold text-sm mb-1 uppercase tracking-tight">Verifikasi Nominal</p>
                            <p class="text-gray-text text-xs leading-relaxed">Pastikan jumlah tagihan <span class="font-bold">Rp 150.000</span> muncul di layar konfirmasi aplikasi Anda.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 shrink-0 flex items-center justify-center bg-blue rounded-2xl text-text-white font-bold shadow-md shadow-blue/20 transition-transform group-hover:scale-110">3</div>
                        <div class="pt-1">
                            <p class="font-bold text-sm mb-1 uppercase tracking-tight">Selesai</p>
                            <p class="text-gray-text text-xs leading-relaxed">Setelah berhasil, klik tombol "Konfirmasi Pembayaran" di samping untuk mempercepat verifikasi.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 p-4 rounded-2xl bg-background border border-gray-secondary">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full bg-blue animate-pulse"></div>
                        <p class="text-[10px] font-bold text-gray-text uppercase">Bantuan Layanan</p>
                    </div>
                    <p class="text-[11px] text-gray-text leading-tight italic">
                        Butuh bantuan? Screenshot halaman ini dan kirim ke Customer Service kami di jam operasional 08:00 - 22:00 WIB.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <script>

        const expiredAt = "{{ $pembayaran->expired_time }}";
        const countdownEl = document.getElementById("countdown");

        const expiredTime = new Date(expiredAt.replace(' ', 'T')).getTime();

        function updateTimer() {
            const now = new Date().getTime();
            const distance = expiredTime - now;

            if (distance > 0) {
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                countdownEl.textContent =
                    `${minutes.toString().padStart(2, '0')}:` +
                    `${seconds.toString().padStart(2, '0')}`;
            } else {
                countdownEl.textContent = "KEDALUWARSA";
                countdownEl.className = "text-red-500 font-bold text-sm tabular-nums";
                clearInterval(timerInterval);
            }
        }

        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer();

    </script>
</body>
</html>