<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Admin\Admin::class);
    Route::get('/admin/identitas', \Identitas\Identitas::class);
    Route::get('/admin/kurikulum/{type}', \Kurikulum\Kurikulum::class);
    Route::get('/admin/akademik/{type}', \Akademik\Akademik::class);
    Route::get('/admin/gedung/{type}', \Gedung\Gedung::class);
    Route::get('/admin/ruangan/{type}', \Ruangan\Ruangan::class);
    Route::get('/admin/golongan/{type}', \Golongan\Golongan::class);
    Route::get('/admin/ptk/{type}', \Ptk\Ptk::class);
    Route::get('/admin/kelas/{type}', \Kelas\Kelas::class);
    Route::get('/admin/statuskepegawaian/{type}', \Statuskepegawaian\Statuskepegawaian::class);
    Route::get('/admin/siswa/{type}', \Siswa\Siswa::class);
    Route::get('/admin/guru/{type}', \Guru\Guru::class);
    Route::get('/admin/kepsek', \Kepsek\Kepsek::class);
    Route::get('/admin/administrator/{type}', \Administrator\Administrator::class);
    Route::get('/admin/kelompok/{type}', \Kelompok\Kelompok::class);
    Route::get('/admin/mapel/{type}', \Mapel\Mapel::class);
    Route::get('/admin/tugas', \Tugas\Tugas::class);
    Route::get('/admin/kompentensidasar', \Kompentensidasar\Kompentensidasar::class);
    Route::get('/admin/penilaiandiri/{type}', \Penilaiandiri\Penilaiandiri::class);
    Route::get('/admin/rentangnilai/{type}', \Rentangnilai\Rentangnilai::class);
    Route::get('/admin/penilaianteman/{type}', \Penilaianteman\Penilaianteman::class);
    Route::get('/admin/absenguru', \Absenguru\Absenguru::class);
    Route::get('/admin/absensiswa', \Absensiswa\Absensiswa::class);
    Route::get('/admin/rekapabsensiswa', \Rekapabsensiswa\Rekapabsensiswa::class);
    Route::get('/admin/kbm', \Kbm\Kbm::class);
    Route::get('/admin/diskusi', \Diskusi\Diskusi::class);
    Route::get('/admin/quiz', \Quiz\Quiz::class);
    Route::get('/admin/datanilaiuts', \Datanilaiuts\Datanilaiuts::class);
    Route::get('/admin/cetakraport', \Cetakraport\Cetakraport::class);
    Route::get('/admin/capaianbelajar', \Capaianbelajar\Capaianbelajar::class);
    Route::get('/admin/ekstrakulikuler', \Ekstrakulikuler\Ekstrakulikuler::class);
    Route::get('/admin/prestasi', \Prestasi\Prestasi::class);
    Route::get('/admin/nilairaport', \Nilairaport\Nilairaport::class);
    Route::get('/admin/cetakraportuts', \Cetakraportuts\Cetakraportuts::class);
    Route::get('/admin/status', \Status\Status::class);
    Route::get('/admin/raportuts', \Raportuts\Raportuts::class);
    Route::get('/admin/jadwalpelajaran/{type}', \Jadwalpelajaran\Jadwalpelajaran::class);
    Route::get('/admin/detailjadwal/{type}', \Detailjadwal\Detailjadwal::class);
    Route::get('/admin/detailtugas/{id_detailjadwal}/{id_guru}', \Detailtugas\Detailtugas::class);
    Route::get('/admin/detailkbm/{id_detailjadwal}/{id_guru}', \Detailkbm\Detailkbm::class);
    Route::get('/admin/detaildiskusi/{id_detailjadwal}/{id_guru}', \Detaildiskusi\Detaildiskusi::class);
    Route::get('/admin/live/{type}', \Live\Live::class);
});

Route::group(['middleware' => 'auth','namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);

});
