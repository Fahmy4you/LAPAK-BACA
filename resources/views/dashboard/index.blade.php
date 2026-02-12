@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Dashboard 
@endsection

@section('container')
  <div class="title-container">
      <div>
          <h1 class="text-xl min-[460px]:text-2xl min-[600px]:text-3xl font-bold mb-2">Selamat {{ $salam }}, <span class="text-blue-600">{{ auth()->user()->nama }}</span> 👋</h1>
          <p class="text-xs min-[460px]:text-[13px] min-[600px]:text-sm text-gray-600">Selamat Datang! Temukan, Pinjam, dan Nikmati Buku Favorit Anda di Sini</p>
      </div>

      {{-- <a href="" class="btn-plus"> <i class='bx bx-plus' ></i>Tambah Data</a> --}}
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

  @can('admin')
    <div class="grid grid-cols-1 min-[640px]:grid-cols-2 min-[1024px]:grid-cols-3 min-[1200px]:grid-cols-4 gap-6 mt-5">

      <!-- Total Transaksi -->
      <div class="cardTrafficDashboard">
          <div class="icon-container bg-blue-100 text-blue-600">
              <i class='bx bx-transfer'></i>
          </div>
          <div>
              <p class="titleCardTrafficDashboard">Total Transaksi</p>
              <p class="countTextCardTrafficDashboard">{{ $totalTransaksi }}</p>
          </div>
      </div>

      <!-- Total User -->
      <div class="cardTrafficDashboard">
          <div class="icon-container bg-green-100 text-green-600">
              <i class='bx bx-user'></i>
          </div>
          <div>
              <p class="titleCardTrafficDashboard">Total User</p>
              <p class="countTextCardTrafficDashboard">{{ $totalUser }}</p>
          </div>
      </div>

      <!-- Total Buku -->
      <div class="cardTrafficDashboard">
          <div class="icon-container bg-yellow-100 text-yellow-600">
              <i class='bx bx-book'></i>
          </div>
          <div>
              <p class="titleCardTrafficDashboard">Total Buku</p>
              <p class="countTextCardTrafficDashboard">{{$totalBuku}}</p>
          </div>
      </div>

      <!-- Total Kategori -->
      <div class="cardTrafficDashboard">
          <div class="icon-container bg-purple-100 text-purple-600">
              <i class='bx bx-category'></i>
          </div>
          <div>
              <p class="titleCardTrafficDashboard">Total Kategori</p>
              <p class="countTextCardTrafficDashboard">12</p>
          </div>
      </div>
    </div>

    <div class="bg-background rounded-lg shadow p-3 mt-5 overflow-x-auto">
      <div id="chartTraffic" class="min-w-[600px]"></div>
    </div>
  @endcan

  <div class="mt-8">
    <h3 class="font-bold text-lg min-[600px]:text-xl">Transaksi Tertunda</h3>

    <div class="flex flex-col gap-5 mt-5">
      @forelse ($transaksiKu as $transaksi)
        <a href="{{ route('transaksi_user.show', ['id' => $transaksi->id_transaksi]) }}" class="block group relative w-full">
          <div class="flex flex-col min-[500px]:flex-row overflow-hidden rounded-2xl bg-background backdrop-blur shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">

            <!-- Status Badge -->
            <span @class([
                'absolute right-3 top-3 z-10 rounded-full px-3 py-1 text-xs font-medium text-white shadow',

                'bg-red-500'   => in_array($transaksi->status_label, ['Ditolak', 'Terlambat']),
                'bg-amber-500' => $transaksi->status_label === 'Dipinjam',
                'bg-blue-500'  => $transaksi->status_label === 'Ditunda',
                'bg-green-500' => $transaksi->status_label === 'Dikembalikan',
            ])>
                {{ $transaksi->status_label }}
            </span>

            <!-- Cover -->
            <div class="w-[120px] aspect-[4/5] shrink-0 overflow-hidden">
                <img
                    src="{{ asset('storage/image/sampul/' . $transaksi->buku->sampul) }}"
                    alt="Cover Buku"
                    class="h-full w-full object-cover transition-transform 
                          duration-500 group-hover:scale-105"
                />
            </div>

            <!-- Content -->
            <div class="flex flex-col p-4 flex-1">
                <!-- Header -->
                <div class="pr-24">
                    <h3 class="text-sm font-semibold text-text leading-snug line-clamp-2">
                        {{ $transaksi->buku->judul_buku }}
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ $transaksi->buku->penulis }}
                    </p>
                </div>

                <div class="flex-1"></div>

                <!-- Transaction Info -->
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs text-gray-600">
                    <p><span class="text-gray-400">ID Transaksi</span><br>
                      <span class="font-medium text-text">{{ $transaksi->id_transaksi }}</span>
                    </p>

                    <p><span class="text-gray-400">Total Peminjaman</span><br>
                      <span class="font-medium text-text">{{ $transaksi->total_pinjam }} Buku</span>
                    </p>

                    <p><span class="text-gray-400">Tanggal Pinjam</span><br>
                      <span class="font-medium text-text">{{ $transaksi->tanggal_pinjam }}</span>
                    </p>

                    <p><span class="text-gray-400">Tanggal Kembali</span><br>
                      <span class="font-medium text-text">{{ $transaksi->tanggal_kembali }}</span>
                    </p>

                    <p><span class="text-gray-400">Transaksi Dibuat</span><br>
                      <span class="font-medium text-text">{{ $transaksi->created_at }}</span>
                    </p>

                    <p><span class="text-gray-400">Terakhir Diubah</span><br>
                      <span class="font-medium text-text">{{ $transaksi->updated_at }}</span>
                    </p>
                </div>

                <div class="flex flex-col min-[820px]:flex-row gap-x-5">
                  <form action="{{ route('hapus_transaksi', ['id' => $transaksi->id_transaksi]) }}" method="POST">
                      @method('DELETE')
                      @csrf
                      <button type="submit" id="btn-delete" data-pesan="Apakah anda yakin ingin menghapus transaksi" class="btn-danger-detail w-full mt-4 justify-center">{{ $transaksi->status == 0 ? 'Batalkan Transaksi' : 'Hapus Riwayat' }}</button>
                  </form>
                </div>
            </div>

          </div>
        </a>

      @empty
        <h3 class="text-sm font-semibold my-5">Anda tidak memiliki transaksi yang sedang ditunda</h3>
      @endforelse
      

    </div>

  </div>

  <div class="mt-8">
    <h3 class="font-bold text-lg min-[600px]:text-xl">Buku Yang Banyak Dipinjam</h3>

    <div class="flex flex-wrap gap-5 mt-5">
      @foreach ($bukuPopuler as $buku)
        
        <a href="{{ route('buku_detail', ['id' => $buku->id_buku]) }}" class="group block w-[280px] rounded-2xl bg-background backdrop-blur shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
      
              <!-- Cover -->
              <div class="relative overflow-hidden rounded-t-2xl aspect-[4/5]">
                  <img
                      src="{{ asset('storage/image/sampul/' . $buku->sampul) }}"
                      alt="Cover Buku"
                      class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
      
                  <!-- Status Badge -->
                  <span class="absolute top-3 right-3 rounded-full {{ $buku->stok <= 0 ? 'bg-red-500/90' : 'bg-emerald-500/90' }}
                              px-3 py-1 text-xs font-medium text-white shadow">
                      {{ $buku->stok <= 0 ? 'Tidak Tersedia' : 'Tersedia' }}
                  </span>
              </div>
      
              <!-- Content -->
              <div class="p-4">
                  <h3 class="text-[15px] font-semibold text-text leading-snug line-clamp-2">
                      {{ $buku->judul_buku }}
                  </h3>
      
                  <p class="mt-1 text-xs text-gray-text">
                      {{ $buku->penulis }}
                  </p>
      
                  <!-- Footer -->
                  <div class="mt-4 flex items-center justify-between">
                      <span class="text-xs font-medium text-gray-text">
                          Stok: <span class="text-text font-semibold">{{ $buku->stok }}</span>
                      </span>
                  </div>
              </div>
          </a>
      @endforeach
        
    </div>
  </div>

  <div class="mt-8">
    <h3 class="font-bold text-lg min-[600px]:text-xl">Kategori Populer</h3>

    <div class="flex flex-wrap mt-8 gap-5 items-center mt-5 gap-3">
      @foreach ($kategoriPopuler as $kategori)
        <a href="{{ route('buku.home') }}?kategori={{ $kategori->id_kategori }}" class="group block rounded-xl min-w-[280px] border border-gray-secondary bg-background p-5 transition hover:-translate-y-1 hover:shadow-lg">

              <!-- Header -->
            <div class="flex items-start justify-between gap-3">
                <h3 class="text-lg font-semibold text-text leading-tight line-clamp-2">
                    {{ $kategori->nama_kategori }}
                </h3>

                <!-- Badge total buku -->
                <span class="shrink-0 rounded-full bg-background px-3 py-1 text-xs
                            font-medium text-blue">
                    {{ $kategori->buku->count() }} Buku
                </span>
            </div>

            <!-- Divider -->
            <div class="my-4 h-px bg-gray-100"></div>

            <!-- Footer info -->
            <p class="text-xs min-[430px]:text-sm text-gray-500 transition">
                Lihat buku →
            </p>
        </a>

      @endforeach
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <script>
    var options = {
      series: [
        {
          name: 'Ditunda',
          data: {{ json_encode($bulanTransaksi['Ditunda']) }}
        }, 
        {
          name: 'Dipinjam',
          data: {{ json_encode($bulanTransaksi['Dipinjam']) }}
        }, 
        {
          name: 'Telat',
          data: {{ json_encode($bulanTransaksi['Telat']) }}
        },
        {
          name: 'Kembali',
          data: {{ json_encode($bulanTransaksi['Kembali']) }}
        },
        {
          name: 'Ditolak',
          data: {{ json_encode($bulanTransaksi['Ditolak']) }}
        }
      ],
      chart: {
        type: 'bar',
        height: 350
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '55%',
          borderRadius: 5,
          borderRadiusApplication: 'end'
        },
      },
      dataLabels: {
        enabled: false
      },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
      },
      xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      },
      yaxis: {
        title: {
          text: 'Transaksi'
        }
      },
      fill: {
        opacity: 1
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val + " Transaksi"
          }
        }
      },
      responsive: [
        {
          breakpoint: 500,
          options: {
            chart: {
              height: 300
            }
          }
        }
      ]
    };

    var chart = new ApexCharts(
      document.querySelector("#chartTraffic"),
      options
    );

    function updateApexTooltipTheme() {
      const tooltip = document.querySelector('.apexcharts-tooltip');
      const theme = document.documentElement.getAttribute('data-theme');

      if (!tooltip) return;

      if (theme === "light") {
        tooltip.classList.remove('apexcharts-theme-dark');
        tooltip.classList.add('apexcharts-theme-light');
      } else {
        tooltip.classList.remove('apexcharts-theme-light');
        tooltip.classList.add('apexcharts-theme-dark');
      }
    }

    chart.render().then(() => {
      // jalankan saat pertama render
      updateApexTooltipTheme();

      // observe perubahan data-theme di <html>
      const observer = new MutationObserver(() => {
        updateApexTooltipTheme();
      });

      observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
      });

      // jaga-jaga karena tooltip sering recreate saat hover
      document.addEventListener('mousemove', () => {
        updateApexTooltipTheme();
      });
    });
  </script>


@endsection