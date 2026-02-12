<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori', [HomeController::class, 'kategori'])->name('kategori.home');
Route::get('/buku', [HomeController::class, 'buku'])->name('buku.home');
Route::get('/buku/{id}', [HomeController::class, 'buku_detail'])->name('buku_detail');
Route::get('/scan-qr', [HomeController::class, 'scan_qr'])->name('scan_qr');
Route::post('/download-qr/{type}/{id}', [HomeController::class, 'download_qr'])->name('download_qr');
Route::post('/execute-qr', [HomeController::class, 'execute_qr'])->name('execute_qr');

Route::middleware('guest')->group(function () {
    Route::get('/authentikasi', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::prefix('/dashboard')->middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout.post');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/editprofil', [DashboardController::class, 'edit_profil'])->name('edit_profil');
    Route::put('/editprofil', [DashboardController::class, 'edit_profil_post'])->name('edit_profil.post');
    Route::put('/editpassword', [DashboardController::class, 'edit_password'])->name('edit_password');
    
    Route::post('/pinjam', [DashboardController::class, 'pinjam'])->name('transaksi_pinjam');

    Route::get('/riwayat', [DashboardController::class, 'riwayat'])->name('riwayat');

    Route::get('/favorit', [DashboardController::class, 'favorit'])->name('favorit');
    Route::post('/favorit/{id}', [DashboardController::class, 'favorit_toggle'])->name('favorit_toggle');
    Route::delete('favorit/{id}', [DashboardController::class, 'favorit_delete'])->name('favorit_delete');

    Route::get('/transaksi-user', [DashboardController::class, 'transaksi_user'])->name('transaksi_user');
    Route::get('/transaksi-user/{id}', [DashboardController::class, 'transaksi_user_detail'])->name('transaksi_user.show');
    Route::delete('/hapus_transaksi/{id}', [DashboardController::class, 'hapus_transaksi'])->name('hapus_transaksi');

    Route::put('/pengembalian', [DashboardController::class, 'pengembalian_update'])->name('pengembalian_update');
    Route::put('/batalkan_pengajuan/{id}', [DashboardController::class, 'batalkan_pengajuan'])->name('batalkan_pengajuan');
    
    Route::get('/list-denda', [DashboardController::class, 'list_denda'])->name('list_denda');
    Route::get('/pembayaran_list', [DashboardController::class, 'pembayaran_list'])->name('pembayaran_list');
    Route::get('/pembayaran', [PembayaranController::class, 'pembayaran'])->name('pembayaran');
    Route::get('/review_pembayaran/{id}', [PembayaranController::class, 'review_pembayaran'])->name('review_pembayaran');
    Route::post('/pembayaran/execute', [PembayaranController::class, 'pembayaran_execute'])->name('pembayaran_execute');

    Route::put('/revisi_tgl', [DashboardController::class, 'revisi_tgl'])->name('revisi_tgl');
    Route::put('/batalkan_revisi_tgl/{id}', [DashboardController::class, 'batalkan_revisi_tgl'])->name('batalkan_revisi_tgl');

    Route::post('/buat-laporan', [LaporanController::class, 'buat_laporan'])->name('buat_laporan');
    Route::resource('laporanku', LaporanController::class);
    

    // Ini Hanya Bisa Diakses Oleh Role Yang ID nya 1 atau admin
    Route::middleware(['role:1'])->group(function () {
        Route::put('/transaksi-editstatus/{id}/{status}', [TransaksiController::class, 'edit_status'])->name('edit_status_transaksi');
        Route::get('/aktifasi-user', [UserController::class, 'aktifasi'])->name('aktifasi');
        Route::put('/aktifasi-user/{id}', [UserController::class, 'aktifasi_toggle'])->name('aktifasi_toggle');
        Route::get('/pengembalian-transaksi', [TransaksiController::class, 'request_transaksi'])->name('transaksi_request');
        Route::put('/pembayaran-denda/{id}', [DendaController::class, 'bayar_denda'])->name('bayar_denda');
        Route::put('/denda-refresh', [DendaController::class, 'denda_refresh'])->name('denda_refresh');
        Route::put('/terima_revisi_tanggal_kembali', [TransaksiController::class, 'terima_revisi_tanggal_kembali'])->name('terima_revisi_tanggal_kembali');
        Route::get('/laporan-admin', [LaporanController::class, 'laporanAdmin'])->name('laporanAdmin');
        Route::post('/terima-laporan', [LaporanController::class, 'terima_laporan'])->name('terima_laporan');
        Route::get('/penyesuaian_tanggal_pinjam', [TransaksiController::class, 'penyesuaian_tanggal_pinjam'])->name('penyesuaian_tanggal_pinjam');
        
        Route::resource('buku', BukuController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('role', RoleController::class);
        Route::resource('user', UserController::class);
        Route::resource('transaksi', TransaksiController::class);
        Route::resource('denda', DendaController::class);
    });
});