<section id="sidebar">
	{{-- <a href="#" class="brand"><i class='bx bx-library icon'></i> LapakBaca</a> --}}
	<a href="{{ route('dashboard') }}" class="brand"><img src="{{ asset('images/man-sitting.svg') }}" class="icon size-8" style='filter: brightness(0) saturate(100%) invert(24%) sepia(98%)
		saturate(600%) hue-rotate(190deg);'/> LapakBaca</a>
	<ul class="side-menu">
		<li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class='bx bxs-dashboard icon' ></i> Dashboard</a></li>
		<li><a href="{{ route('edit_profil') }}" class="{{ request()->routeIs('edit_profil') ? 'active' : '' }}"><i class='bx bxs-user icon' ></i> Profil</a></li>
		<li>
			<a href="#" class="{{ request()->routeIs('transaksi_user', 'transaksi_user.show', 'riwayat', 'list_denda', 'laporanku.index', 'pembayaran_list')  ? 'active' : '' }}"><i class='bx bx-street-view icon'></i> Transaksi <i class='bx bx-chevron-right icon-right' ></i></a>
			<ul class="side-dropdown {{ request()->routeIs('transaksi_user', 'transaksi_user.show', 'riwayat', 'list_denda', 'laporanku.index', 'pembayaran_list')  ? 'show' : '' }}">
				<li><a href="{{ route('transaksi_user') }}" class="{{ request()->routeIs('transaksi_user', 'transaksi_user.show') ? 'active' : '' }}">Peminjaman</a></li>
				<li><a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'active' : '' }}">Riwayat</a></li>
				<li><a href="{{ route('list_denda') }}" class="{{ request()->routeIs('list_denda') ? 'active' : '' }}">Denda</a></li>
				<li><a href="{{ route('laporanku.index') }}" class="{{ request()->routeIs('laporanku.index') ? 'active' : '' }}">Laporanku</a></li>
				<li><a href="{{ route('pembayaran_list') }}" class="{{ request()->routeIs('pembayaran_list') ? 'active' : '' }}">Pembayaran</a></li>
			</ul>
		</li>
		<li><a href="{{ route('favorit') }}" class="{{ request()->routeIs('favorit') ? 'active' : '' }}"><i class='bx bxs-bookmarks icon' ></i> Favorit</a></li>
		{{-- <li>
			<a href="#" class="{{ request()->is('dashboard/favorit') || request()->is('dashboard/scan-qr') ? 'active' : '' }}"><i class='bx bxs-donate-heart icon'></i> Peminjaman <i class='bx bx-chevron-right icon-right' ></i></a>
			<ul class="side-dropdown {{ request()->is('dashboard/favorit') || request()->is('dashboard/scan-qr') ? 'show' : '' }}">
				<li><a href="{{ route('favorit') }}" class="{{ request()->is('dashboard/favorit') ? 'active' : '' }}">Favorit</a></li>
				<li><a href="{{ route('kategori.index') }} class="{{ request()->is('dashboard/scan-qr') ? 'active' : '' }}">Scan QR</a></li>
			</ul>
		</li> --}}
		
		
		@can('admin')
			<li class="divider" data-text="ADMIN">ADMIN</li>
			<li>
				<a href="#" class="{{ request()->routeIs('transaksi.*', 'transaksi_request', 'denda.*', 'penyesuaian_tanggal_pinjam') ? 'active' : '' }}"><i class='bx bx-spreadsheet icon'></i> Transaksi <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul class="side-dropdown {{ request()->routeIs('transaksi.*', 'transaksi_request', 'denda.*', 'penyesuaian_tanggal_pinjam') ? 'show' : '' }}">
					<li><a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">Transaksi</a></li>
					<li><a href="{{ route('transaksi_request') }}" class="{{ request()->routeIs('transaksi_request') ? 'active' : '' }}">Pengembalian</a></li>
					<li><a href="{{ route('penyesuaian_tanggal_pinjam') }}" class="{{ request()->routeIs('penyesuaian_tanggal_pinjam') ? 'active' : '' }}">Revisi</a></li>
					<li><a href="{{ route('denda.index') }}" class="{{ request()->routeIs('denda.*') ? 'active' : '' }}">Denda</a></li>
				</ul>
			</li>
			<li>
				<a href="#" class="{{ request()->routeIs('kategori.*', 'buku.*') ? 'active' : '' }}"><i class='bx bxs-book icon' ></i> Katalog <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul class="side-dropdown {{ request()->routeIs('kategori.*', 'buku.*') ? 'show' : '' }}">
					<li><a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">Buku</a></li>
					<li><a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">Kategori</a></li>
				</ul>
			</li>
			<li>
				<a href="#" class="{{ request()->routeIs('role.*', 'user.*', 'aktifasi') ? 'active' : '' }}"><i class='bx bxs-user-detail icon' ></i> Keanggotaan <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul class="side-dropdown {{ request()->routeIs('role.*', 'user.*', 'aktifasi') ? 'show' : '' }}">
					{{-- <li><a href="{{ route('role.index') }}" class="{{ request()->is('dashboard/role*') ? 'active' : '' }}">Hak Akses</a></li> --}}
					<li><a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">Pengguna</a></li>
					<li><a href="{{ route('aktifasi') }}" class="{{ request()->routeIs('aktifasi') ? 'active' : '' }}">Aktifasi</a></li>
				</ul>
			</li>
			<li><a href="{{ route('laporanAdmin') }}" class="{{ request()->routeIs('laporanAdmin') ? 'active' : '' }}"><i class='bx bxs-hand icon' ></i> Laporan</a></li>
		@endcan

		<div class="mt-auto">
			<li class="mt-5"><a href="{{ route('buku.home') }}"><i class='bx bxs-home icon'></i> Pinjam Buku</a></li>
			<li id="toggle-sidebar-2" class="hidden"><a><i class='bx bx-collapse icon' ></i> <span>Perkecil</span></a></li>
		</div> 
	</ul>
</section>