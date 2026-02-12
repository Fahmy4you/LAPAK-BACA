<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LapakBaca | Scanner QR</title>
    @vite(['resources/css/app.css'])
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Parisienne&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            margin: 0;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }
        :root {
            --brand-bg: #1e3a8a; /* blue-900 */
            --brand-border: #1e40af; /* blue-800 */
            --brand-primary: #3b82f6; /* blue-500 */
            --brand-secondary: #93c5fd; /* blue-300 */
            --brand-hover: #bfdbfe; /* blue-200 */
        }

        body.error {
            --brand-bg: #7f1d1d; /* red-900 */
            --brand-border: #991b1b; /* red-800 */
            --brand-primary: #ef4444; /* red-500 */
            --brand-secondary: #fca5a5; /* red-300 */
            --brand-hover: #fecaca; /* red-200 */
        }

        .dynamic-bg { background-color: var(--brand-bg); }
        .dynamic-border { border-color: var(--brand-border); }
        .dynamic-text-primary { color: var(--brand-primary); }
        .dynamic-text-secondary { color: var(--brand-secondary); }
        .dynamic-bg-light { background-color: rgba(59, 130, 246, 0.2); }
        
        body.error .dynamic-bg-light { background-color: rgba(239, 68, 68, 0.2); }
        body.error #copy-btn:hover { background-color: var(--brand-hover); }
        
        /* Transition untuk efek halus saat ganti state */
        .transition-theme { transition: all 0.3s ease-in-out; }

        #reader {
            width: 100vw !important;
            height: 100vh !important;
            border: none !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Memperbaiki masalah zoom: Menggunakan contain atau penyesuaian scale */
        #reader video {
            object-fit: cover !important; /* Tetap cover untuk full screen, tapi kita atur aspect ratio di JS */
            width: 100% !important;
            height: 100% !important;
        }
        
        #reader__scan_region {
            background: rgba(0,0,0,0.3);
        }

        /* Animasi Transisi Berhasil */
        .scan-success-zoom {
            transform: scale(1.5); /* Kurangi intensitas zoom agar tidak berlebihan */
            filter: brightness(1.3);
            transition: all 0.4s ease-in-out;
        }

        .ui-overlay {
            z-index: 50;
        }

        /* Scanning Line Animation */
        .scanner-line {
            height: 2px;
            background: var(--color-blue-500);
            box-shadow: 0 0 15px var(--color-blue-500);
            position: absolute;
            width: 80%;
            left: 10%;
            top: 50%;
            animation: move-line 3s infinite linear;
            z-index: 10;
        }
        @keyframes move-line {
            0% { top: 30%; }
            50% { top: 70%; }
            100% { top: 30%; }
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-left-color: var(--brand-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-state { flex-direction: column; align-items: center; }
    </style>
</head>
<body class="bg-black text-white h-screen flex flex-col items-center justify-center">

    <!-- Container Scanner -->
    <div id="reader-container" class="relative w-full h-full overflow-hidden flex items-center justify-center">
        <div id="reader"></div>
        
        <!-- Laser Scanner Effect -->
        <div id="scanner-laser" class="scanner-line"></div>

        <!-- Frame Overlay -->
        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
            <div class="w-64 h-64 border-2 border-blue-500/50 rounded-2xl relative">
                <!-- Sudut Siku -->
                <div class="absolute -top-1 -left-1 w-8 h-8 border-t-4 border-l-4 border-blue-500 rounded-tl-lg"></div>
                <div class="absolute -top-1 -right-1 w-8 h-8 border-t-4 border-r-4 border-blue-500 rounded-tr-lg"></div>
                <div class="absolute -bottom-1 -left-1 w-8 h-8 border-b-4 border-l-4 border-blue-500 rounded-bl-lg"></div>
                <div class="absolute -bottom-1 -right-1 w-8 h-8 border-b-4 border-r-4 border-blue-500 rounded-br-lg"></div>
            </div>
        </div>
    </div>

    <!-- UI Buttons -->
    <div class="ui-overlay fixed bottom-10 w-full px-6 flex flex-col items-center gap-4">
        <p id="status-text" class="text-xs font-medium tracking-wider uppercase bg-black/60 px-4 py-2 rounded-full border border-white/10 backdrop-blur-md mb-2">Arahkan kamera ke QR Code</p>
        
        <div class="flex items-center justify-center gap-4 w-full max-w-md">
            <!-- Button Kembali -->
            <button onclick="window.history.back()" class="flex items-center justify-center w-14 h-14 bg-white/10 backdrop-blur-xl rounded-full border border-white/20 hover:bg-white/20 transition-all active:scale-90">
                <i class='bx bx-left-arrow-alt text-2xl'></i>
            </button>

            <!-- Input File -->
            <input type="file" id="qr-input-file" accept="" class="hidden">
            
            <!-- Button Upload -->
            <button onclick="document.getElementById('qr-input-file').click()" class="flex-1 flex items-center justify-center gap-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-4 px-6 rounded-2xl shadow-lg transition-all transform active:scale-95 cursor-pointer">
                <i class='bx bx-image-add text-2xl'></i>
                <span class="whitespace-nowrap">Pilih Gambar</span>
            </button>
        </div>
    </div>

    <!-- Modal Hasil -->
    <div id="result-modal" class="fixed inset-0 z-[100] flex hidden items-center justify-center p-6 bg-black/90 backdrop-blur-md">
        <div class="dynamic-bg w-full max-w-sm rounded-[2rem] p-8 border dynamic-border shadow-2xl transition-theme">
            <div class="loading-state flex transition-theme">
                <div class="spinner mb-4 transition-theme"></div>
                <p class="text-white font-medium animate-pulse">Memproses QR...</p>
            </div>

            <div class="content-state">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 dynamic-bg-light rounded-full flex items-center justify-center transition-theme">
                        <i id="status-icon" class='bx bx-check text-4xl dynamic-text-primary transition-theme'></i>
                    </div>
                </div>

                <h2 id="modal-title" class="text-xl font-bold mb-2 text-center text-white transition-theme">
                    QR Berhasil Terpindai
                </h2>
                <p id="modal-subtitle" class="dynamic-text-primary text-sm text-center mb-6 transition-theme">
                    Informasi yang ditemukan:
                </p>
                
                <div id="result-content" class="hidden bg-black/40 p-5 rounded-2xl break-all dynamic-text-secondary mb-8 border dynamic-border text-center text-sm font-mono transition-theme">
                    https://example.com/secure-data-access
                </div>
                
                <div class="flex flex-col gap-3">
                    <button id="copy-btn" class="hidden w-full bg-white text-black font-bold py-4 rounded-2xl hover:opacity-90 transition-all">
                        Salin Tautan
                    </button>
                    <button onclick="resetScanner()" id="action-btn" class="w-full dynamic-border border bg-transparent text-white font-medium py-4 rounded-2xl hover:bg-white/10 transition-all">
                        Scan Lagi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <audio id="beep-sound" preload="auto">
        <source src="https://assets.mixkit.co/active_storage/sfx/2358/2358-preview.mp3" type="audio/mpeg">
    </audio>

    <script>
        let html5QrCode;

        // ===== ELEMENT =====
        const beepSound = document.getElementById('beep-sound');
        const scannerContainer = document.getElementById('reader-container');
        const laser = document.getElementById('scanner-laser');
        const statusText = document.getElementById('status-text');
        const resultModal = document.getElementById('result-modal');
        const resultContent = document.getElementById('result-content');
        const fileInput = document.getElementById('qr-input-file');
        const urlExecute = "{{ route('execute_qr') }}";
        const modal_title = document.getElementById('modal-title');
        const modal_subtitle = document.getElementById('modal-subtitle');
        const status_icon = document.getElementById('status-icon');
        const content_state = document.querySelector('.content-state');
        const loading_state = document.querySelector('.loading-state');
        const scan_lagi = document.getElementById('action-btn');

        // ===== STATE =====
        let isProcessing = false;

        // ===== CONFIG =====
        const scannerConfig = {
            fps: 20,
            qrbox: (w, h) => {
                const size = Math.min(w, h) * 0.6;
                return { width: size, height: size };
            },
            videoConstraints: {
                facingMode: "environment",
                width: { ideal: 1280 },
                height: { ideal: 720 }
            }
        };

        // ===== COSTUMISASI MODAL =====
        function costumTextModal(text) {
            if(document.body.classList.contains('error')) {
                modal_title.innerText = "Terjadi Kesalahan";
                status_icon.className = 'bx bx-x text-4xl dynamic-text-primary transition-theme';
            } else {
                modal_title.innerText = "QR Berhasil Terpindai";
                status_icon.className = 'bx bx-check text-4xl dynamic-text-primary transition-theme';
            }

            modal_subtitle.innerHTML = text;
        }

        // ===== INIT =====
        function createScanner() {
            if (html5QrCode) {
                try {
                    html5QrCode.clear();
                } catch (e) {}
            }
            html5QrCode = new Html5Qrcode("reader");
        }

        // ===== UTIL =====
        function playBeep() {
            beepSound.play().catch(() => {});
        }

        async function stopScannerIfRunning() {
            try {
                if (html5QrCode?.getState?.() === Html5QrcodeScannerState.SCANNING) {
                    await html5QrCode.stop();
                }
            } catch (e) {}
        }

        async function hardResetScanner() {
            try {
                await stopScannerIfRunning();
            } catch (e) {}

            try {
                html5QrCode.clear();
            } catch (e) {}

            createScanner();
        }


        // ===== SCAN SUCCESS =====
        async function handleScanSuccess(decodedText) {
            document.body.classList.remove('error');
            content_state.classList.add('hidden');
            loading_state.classList.remove('hidden')
            resultModal.classList.remove('hidden');
            scan_lagi.classList.remove('remove')

            if (isProcessing) return;
            isProcessing = true;

            playBeep();
            laser.style.display = 'none';
            statusText.innerText = "Berhasil!";
            const csrf_token = "{{ csrf_token() }}"

            await hardResetScanner();

            const res = await fetch(urlExecute, {
                method: "POST",
                headers: {
                    'Content-Type': 'aplication/json',
                    'X-CSRF-TOKEN': csrf_token,
                    'Accept': 'aplication/json'
                },
                body: JSON.stringify({
                    decodedText: decodedText
                })
            })

            const data = await res.json();
            console.log(data)
            loading_state.classList.add('hidden')
            content_state.classList.remove('hidden');

            if(data.sukses == false) {
                const pesan = data.pesan;
                document.body.classList.add('error');
                costumTextModal(pesan);
            } else {
                scan_lagi.classList.add('remove')
                let countdown = 3;

                costumTextModal(`Berpindah ke halaman detail ${data.type} dalam <b>${countdown}</b>...`);

                const interval = setInterval(() => {
                    countdown--;

                    if (countdown <= 0) {
                        clearInterval(interval);
                        window.location.href = data.redirect;
                        return;
                    }

                    costumTextModal(`Berpindah ke halaman detail ${data.type} dalam <b>${countdown}</b>...`);
                }, 1000);
            }
            // setTimeout(() => showResult(decodedText), 300);
        }

        // ===== CAMERA SCAN =====
        async function startCameraScanner() {
            isProcessing = false;
            laser.style.display = 'block';
            statusText.innerText = "Arahkan kamera ke QR Code";
            

            await hardResetScanner();

            try {
                await html5QrCode.start(
                    { facingMode: "environment" },
                    scannerConfig,
                    handleScanSuccess,
                    () => {}
                );
            } catch (err) {
                statusText.innerText = "Gagal mengakses kamera";
            }
        }

        // ===== FILE SCAN =====
        async function scanFromFile(file) {
            if (!file) return;

            isProcessing = false;
            laser.style.display = 'none';
            statusText.innerText = "Memindai dari gambar…";

            await hardResetScanner();

            try {
                const result = await html5QrCode.scanFile(file, true);
                await hardResetScanner();
                handleScanSuccess(result);
            } catch (e) {
                statusText.innerText = "QR tidak ditemukan";
                await hardResetScanner();
                setTimeout(() => startCameraScanner(), 2000);
            } finally {
                // 🔥 penting biar bisa upload file yang sama
                fileInput.value = "";
            }
        }

        // ===== RESULT MODAL =====
        // function showResult(text) {
        //     resultContent.innerText = text;
        //     resultModal.classList.remove('hidden');

        //     const copyBtn = document.getElementById('copy-btn');
        //     copyBtn.onclick = () => {
        //         navigator.clipboard.writeText(text);
        //         copyBtn.innerText = "Tersalin!";
        //         setTimeout(() => copyBtn.innerText = "Salin Tautan", 2000);
        //     };
        // }

        async function resetScanner() {
            resultModal.classList.add('hidden');
            await startCameraScanner();
        }

        // ===== EVENTS =====
        fileInput.addEventListener('change', e => {
            scanFromFile(e.target.files[0]);
        });

        window.addEventListener('load', () => {
            createScanner();
            startCameraScanner();
        });
    </script>


</body>
</html>