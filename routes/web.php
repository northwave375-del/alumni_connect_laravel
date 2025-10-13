<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Alumni\DashboardController as AlumniDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Admin\PembayaranSiswaController;
use App\Http\Controllers\Admin\JenisPembayaranController;
use App\Http\Controllers\Admin\LaporanPembayaranController;
use App\Http\Controllers\Admin\AlumniPaymentController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('homepage');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public Routes
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/{id}', [LowonganController::class, 'show'])->name('lowongan.show');
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/{id}', [ForumController::class, 'show'])->name('forum.show');

// Statistics API
Route::get('/api/statistics', [StatisticsController::class, 'getStats'])->name('api.statistics');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('alumni', \App\Http\Controllers\Admin\AlumniController::class);
    Route::patch('/alumni/{id}/quick-verification', [\App\Http\Controllers\Admin\AlumniController::class, 'quickVerification'])->name('alumni.quick-verification');
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);
    Route::patch('/berita/{id}/status', [\App\Http\Controllers\Admin\BeritaController::class, 'updateStatus'])->name('berita.status');
    Route::resource('lowongan', \App\Http\Controllers\Admin\LowonganController::class);
    Route::patch('/lowongan/{id}/status', [\App\Http\Controllers\Admin\LowonganController::class, 'updateStatus'])->name('lowongan.status');
    Route::resource('galeri', \App\Http\Controllers\Admin\GaleriController::class);
    Route::resource('forum', \App\Http\Controllers\Admin\ForumController::class);
    Route::patch('/forum/{id}/status', [\App\Http\Controllers\Admin\ForumController::class, 'updateStatus'])->name('forum.status');
    Route::post('/forum/{topicId}/post', [\App\Http\Controllers\Admin\ForumController::class, 'storePost'])->name('forum.post.store');
    Route::post('/forum/post/{postId}/reply', [\App\Http\Controllers\Admin\ForumController::class, 'storeReply'])->name('forum.post.reply');
    Route::delete('/forum/post/{postId}', [\App\Http\Controllers\Admin\ForumController::class, 'deletePost'])->name('forum.post.delete');
    Route::resource('feedback', \App\Http\Controllers\Admin\FeedbackController::class);
    Route::resource('jurusan', \App\Http\Controllers\Admin\JurusanController::class);
    Route::patch('/jurusan/{id}/toggle-status', [\App\Http\Controllers\Admin\JurusanController::class, 'toggleStatus'])->name('jurusan.toggle-status');
    
    // Pembayaran Siswa Routes
    Route::get('/pembayaran/dashboard', [PembayaranSiswaController::class, 'dashboard'])->name('pembayaran.dashboard');
    Route::resource('pembayaran-siswa', PembayaranSiswaController::class);
    Route::get('/pembayaran-siswa/{pembayaranSiswa}/kwitansi', [PembayaranSiswaController::class, 'generateKwitansi'])->name('pembayaran-siswa.kwitansi');
    
    // Jenis Pembayaran Routes
    Route::resource('jenis-pembayaran', JenisPembayaranController::class);
    
    // Laporan Pembayaran Routes
    Route::get('/laporan-pembayaran', [LaporanPembayaranController::class, 'index'])->name('laporan-pembayaran.index');
    Route::get('/laporan-pembayaran/pdf', [LaporanPembayaranController::class, 'generatePDF'])->name('laporan-pembayaran.pdf');
    Route::get('/laporan-pembayaran/export-pdf', [LaporanPembayaranController::class, 'generatePDF'])->name('laporan-pembayaran.export-pdf');
    
    // Alumni Payments Routes
    Route::get('/alumni-payments/dashboard', [AlumniPaymentController::class, 'dashboard'])->name('alumni-payments.dashboard');
    Route::get('/alumni-payments/search-alumni', [AlumniPaymentController::class, 'searchAlumni'])->name('alumni-payments.search-alumni');
    Route::resource('alumni-payments', AlumniPaymentController::class);
    Route::get('/alumni-payments/{alumniPayment}/pdf', [AlumniPaymentController::class, 'generatePDF'])->name('alumni-payments.pdf');
    
    // Laporan Pembayaran Routes
    Route::get('/laporan-pembayaran/export-excel', [LaporanPembayaranController::class, 'exportExcel'])->name('laporan-pembayaran.export-excel');
    
    // Footer Settings Routes
    Route::get('/footer', [FooterController::class, 'index'])->name('footer.index');
    Route::put('/footer', [FooterController::class, 'update'])->name('footer.update');
});

// Alumni Routes
Route::middleware(['auth', 'alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AlumniDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AlumniDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/change-password', [AlumniDashboardController::class, 'changePassword'])->name('change-password');
    
    // Alumni Network
    Route::get('/network', [\App\Http\Controllers\Alumni\NetworkController::class, 'index'])->name('network');
    Route::get('/network/{id}', [\App\Http\Controllers\Alumni\NetworkController::class, 'show'])->name('network.show');
    Route::get('/statistics', [\App\Http\Controllers\Alumni\NetworkController::class, 'statistics'])->name('statistics');
    
    // Alumni Content Pages
    Route::get('/kegiatan', [\App\Http\Controllers\Alumni\KegiatanController::class, 'index'])->name('kegiatan');
    Route::get('/kegiatan/{id}', [\App\Http\Controllers\Alumni\KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::get('/lowongan', [\App\Http\Controllers\Alumni\LowonganController::class, 'index'])->name('lowongan');
    Route::get('/lowongan/{id}', [\App\Http\Controllers\Alumni\LowonganController::class, 'show'])->name('lowongan.show');
    Route::get('/forum', [\App\Http\Controllers\Alumni\ForumController::class, 'index'])->name('forum');
    Route::get('/forum/{id}', [\App\Http\Controllers\Alumni\ForumController::class, 'show'])->name('forum.show');
    Route::post('/forum/{topicId}/post', [\App\Http\Controllers\Alumni\ForumController::class, 'storePost'])->name('forum.post.store');
    Route::post('/forum/post/{postId}/reply', [\App\Http\Controllers\Alumni\ForumController::class, 'storeReply'])->name('forum.post.reply');
    Route::get('/galeri', [\App\Http\Controllers\Alumni\GaleriController::class, 'index'])->name('galeri');
    Route::get('/galeri/{id}', [\App\Http\Controllers\Alumni\GaleriController::class, 'show'])->name('galeri.show');
});
