<?php

use App\Http\Controllers\BPBDController;
use App\Http\Controllers\DamkarController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DeskripsiBPBDController;
use App\Http\Controllers\DeskripsiDamkarController;
use App\Http\Controllers\DeskripsiSATPOLPPController;
use App\Http\Controllers\DokumenPublikController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KelolaAdminController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfilBadanController;
use App\Http\Controllers\SambutanController;
use App\Http\Controllers\SATPOLPPController;
use App\Http\Controllers\StatistikDamkarController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\TupoksiBPBDController;
use App\Http\Controllers\TupoksiDamkarController;
use App\Http\Controllers\TupoksiSATPOLPPController;
use App\Models\DeskripsiDamkar;
use App\Models\KelolaAdmin;
use App\Models\StatistikDamkar;
use App\Models\User;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::get('/', [DashboardController::class, 'index'])->name('HomePage');


//struktur organisasi
Route::get('/HalamanStrukturOrganisasi', [StrukturOrganisasiController::class, 'showSO'])->name('HalamanStrukturOrganisasi');


//damkar
Route::get('/Halamandamkar', [DamkarController::class, 'showDamkar'])->name('Halamandamkar');
Route::get('/damkar/{id}', [DamkarController::class, 'show'])->name('damkar.show');

//bpdb
Route::get('/HalamanBPBD', [BPBDController::class, 'showBPBD'])->name('HalamanBPBD');
Route::get('/bpdb/{id}', [BPBDController::class, 'show'])->name('bpbd.show');

//satpoll
Route::get('/HalamanSATPOLPP', [SATPOLPPController::class, 'showSATPOLPP'])->name('HalamanSATPOLPP');
Route::get('/satpolpp/{id}', [SATPOLPPController::class, 'show'])->name('satpolpp.show');

Route::get('/kontak', [KontakController::class, 'showProfilbadan'])->name('kontak');

Route::get('/dokumenPublik', [DokumenPublikController::class, 'showdokumenPublik'])->name('dokumenPublik');

Route::get('/HalamanGaleriDokumentasi', function () {
    return view('HalamanGaleriDokumentasi');
})->name('HalamanGaleriDokumentasi');

Route::get('/sambutan', function () {
    return view('sambutan');
})->name('sambutan');

Route::get('/sambutan', [SambutanController::class, 'showSambutan'])->name('sambutan');
Route::get('/profilbadan', [ProfilBadanController::class, 'showProfilbadan'])->name('profilbadan');

// ===== LOGIN ADMIN =====
Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::post('/superadmin/logout', [AdminController::class, 'logoutSuperAdmin'])->name('superadmin.logout');


Route::get('/HalamanGaleriDokumentasi', [GaleriController::class, 'galeriview'])->name('HalamanGaleriDokumentasi');

Route::middleware('role.superadmin')->group(function () {
    Route::get('/superadmin/dashboard', [KelolaAdminController::class, 'dashboard'])->name('superadmin.dashboard');

    //kelola admin
    Route::get('/kelola-admin', [KelolaAdminController::class, 'index'])->name('superadmin.kelolaAdmin');
    Route::post('/kelola-admin/store', [KelolaAdminController::class, 'store'])->name('superadmin.kelolaAdmin.store');
    Route::post('/superadmin/kelola-admin/update/{id}', [KelolaAdminController::class, 'update'])->name('superadmin.kelolaAdmin.update');
    Route::delete('/kelola-admin/delete/{id}', [KelolaAdminController::class, 'destroy'])->name('superadmin.kelolaAdmin.destroy');

    //panduan
    Route::get('/panduan', [KelolaAdminController::class, 'panduan'])->name('superadmin.panduan');

});


Route::middleware('admin')->group(function () {
    Route::get('/admin.dashboardAdmin', [DashboardAdminController::class, 'index'])->name('admin.dashboardAdmin');

    //carousel
    Route::get('/admin/carousel-hero', [HeroController::class, 'index'])->name('admin.carouselHeroAdmin');
    Route::get('/admin/carousel-hero/create', [HeroController::class, 'create'])->name('admin.carouselHeroCreate');
    Route::post('/admin/carouselHeroAdmin', [HeroController::class, 'store'])->name('carouselHero.store');
    Route::put('/admin/carouselHeroAdmin/update/{id}', [HeroController::class, 'update'])->name('carouselHero.update');
    Route::get('/admin/carousel-hero/edit/{id}', [HeroController::class, 'edit'])->name('carouselHero.edit');
    Route::delete('/admin/carousel-hero/{id}', [HeroController::class, 'destroy'])->name('carouselHero.destroy');

    //sambutan
    Route::get('/admin/sambutan', [SambutanController::class, 'index'])->name('admin.sambutanAdmin');
    Route::get('/admin/sambutan/create', [SambutanController::class, 'create'])->name('admin.createSambutan');
    Route::post('/admin/sambutan', [SambutanController::class, 'store'])->name('sambutan.store');
    Route::put('/admin/sambutan/update/{id}', [SambutanController::class, 'update'])->name('sambutan.update');
    Route::get('/admin/sambutan/edit/{id}', [SambutanController::class, 'edit'])->name('sambutan.edit');
    Route::delete('/admin/sambutan/{id}', [SambutanController::class, 'destroy'])->name('sambutan.destroy');

    //profil badan
    Route::get('/admin/profilbadan', [ProfilBadanController::class, 'index'])->name('admin.profilBadanAdmin');
    Route::get('/admin/profilbadan/create', [ProfilBadanController::class, 'create'])->name('admin.createprofilBadanAdmin');
    Route::post('/admin/profilbadan', [ProfilBadanController::class, 'store'])->name('profilbadanAdmin.store');
    Route::get('/admin/profilbadan/edit/{id}', [ProfilBadanController::class, 'edit'])->name('profilbadanAdmin.edit');
    Route::delete('/admin/profilbadan/{id}', [ProfilBadanController::class, 'destroy'])->name('profilbadanAdmin.destroy');
    Route::put('/admin/profilbadan/update/{id}', [ProfilBadanController::class, 'update'])->name('profilbadanAdmin.update');

    //damkar
    Route::get('/admin/damkar', [DamkarController::class, 'index'])->name('admin.damkarAdmin');
    Route::get('/admin/damkar/create', [DamkarController::class, 'create'])->name('admin.createdamkarAdmin');
    Route::post('/admin/damkar', [DamkarController::class, 'store'])->name('damkarAdmin.store');
    Route::get('/admin/damkar/edit/{id}', [DamkarController::class, 'edit'])->name('damkarAdmin.edit');
    Route::delete('/admin/damkar/{id}', [DamkarController::class, 'destroy'])->name('damkarAdmin.destroy');
    Route::put('/admin/damkar/update/{id}', [DamkarController::class, 'update'])->name('damkarAdmin.update');


    //deskripsi damkar
    Route::get('/admin/deskripsiDamkarAdmin', [DeskripsiDamkarController::class, 'index'])->name('admin.deskripsiDamkarAdmin');
    Route::get('/admin/deskripsiDamkarAdmin/create', [DeskripsiDamkarController::class, 'create'])->name('admin.createdeskripsiDamkarAdmin');
    Route::post('/admin/deskripsiDamkarAdmin', [DeskripsiDamkarController::class, 'store'])->name('deskripsiDamkarAdmin.store');
    Route::get('/admin/deskripsiDamkarAdmin/edit/{id}', [DeskripsiDamkarController::class, 'edit'])->name('deskripsiDamkarAdmin.edit');
    Route::delete('/admin/deskripsiDamkarAdmin/{id}', [DeskripsiDamkarController::class, 'destroy'])->name('deskripsiDamkarAdmin.destroy');
    Route::put('/admin/deskripsiDamkarAdmin/update/{id}', [DeskripsiDamkarController::class, 'update'])->name('deskripsiDamkarAdmin.update');
    Route::post('/admin/kontakDamkar/store', [DeskripsiDamkarController::class, 'storeContact'])->name('kontakDamkar.store');

    //bpbd
    Route::get('/admin/bpbd', [BPBDController::class, 'index'])->name('admin.bpbdAdmin');
    Route::get('/admin/bpbd/create', [BPBDController::class, 'create'])->name('admin.createbpbdAdmin');
    Route::post('/admin/bpbd', [BPBDController::class, 'store'])->name('bpbdAdmin.store');
    Route::get('/admin/bpbd/edit/{id}', [BPBDController::class, 'edit'])->name('bpbdAdmin.edit');
    Route::delete('/admin/bpbd/{id}', [BPBDController::class, 'destroy'])->name('bpbdAdmin.destroy');
    Route::put('/admin/bpbd/update/{id}', [BPBDController::class, 'update'])->name('bpbdAdmin.update');

    //deskripsi BPBD
    Route::get('/admin/deskripsiBPBDAdmin', [DeskripsiBPBDController::class, 'index'])->name('admin.deskripsiBPBDAdmin');
    Route::get('/admin/deskripsiBPBDAdmin/create', [DeskripsiBPBDController::class, 'create'])->name('admin.createdeskripsiBPBDAdmin');
    Route::post('/admin/deskripsiBPBDAdmin', [DeskripsiBPBDController::class, 'store'])->name('deskripsiBPBDAdmin.store');
    Route::get('/admin/deskripsiBPBDAdmin/edit/{id}', [DeskripsiBPBDController::class, 'edit'])->name('deskripsiBPBDAdmin.edit');
    Route::delete('/admin/deskripsiBPBDAdmin/{id}', [DeskripsiBPBDController::class, 'destroy'])->name('deskripsiBPBDAdmin.destroy');
    Route::put('/admin/deskripsiBPBDAdmin/update/{id}', [DeskripsiBPBDController::class, 'update'])->name('deskripsiBPBDAdmin.update');
    Route::post('/admin/kontakBPBD/store', [DeskripsiBPBDController::class, 'storeContact'])->name('kontakBPBD.store');

    //satpolpp
    Route::get('/admin/satpolpp', [SATPOLPPController::class, 'index'])->name('admin.satpolppAdmin');
    Route::get('/admin/satpolpp/create', [SATPOLPPController::class, 'create'])->name('admin.createsatpolppAdmin');
    Route::post('/admin/satpolpp', [SATPOLPPController::class, 'store'])->name('satpolppAdmin.store');
    Route::get('/admin/satpolpp/edit/{id}', [SATPOLPPController::class, 'edit'])->name('satpolppAdmin.edit');
    Route::delete('/admin/satpolpp/{id}', [SATPOLPPController::class, 'destroy'])->name('satpolppAdmin.destroy');
    Route::put('/admin/satpolpp/update/{id}', [SATPOLPPController::class, 'update'])->name('satpolppAdmin.update');

    //deskripsi SATPOLPP
    Route::get('/admin/deskripsiSATPOLPPAdmin', [DeskripsiSATPOLPPController::class, 'index'])->name('admin.deskripsiSATPOLPPAdmin');
    Route::get('/admin/deskripsiSATPOLPPAdmin/create', [DeskripsiSATPOLPPController::class, 'create'])->name('admin.createdeskripsiSATPOLPPAdmin');
    Route::post('/admin/deskripsiSATPOLPPAdmin', [DeskripsiSATPOLPPController::class, 'store'])->name('deskripsiSATPOLPPAdmin.store');
    Route::get('/admin/deskripsiSATPOLPPAdmin/edit/{id}', [DeskripsiSATPOLPPController::class, 'edit'])->name('deskripsiSATPOLPPAdmin.edit');
    Route::delete('/admin/deskripsiSATPOLPPAdmin/{id}', [DeskripsiSATPOLPPController::class, 'destroy'])->name('deskripsiSATPOLPPAdmin.destroy');
    Route::put('/admin/deskripsiSATPOLPPAdmin/update/{id}', [DeskripsiSATPOLPPController::class, 'update'])->name('deskripsiSATPOLPPAdmin.update');
    Route::post('/admin/kontakBPBD/store', [DeskripsiSATPOLPPController::class, 'storeContact'])->name('kontakBPBD.store');

    //struktur organisasi
    Route::get('/admin/strukturorganisasiAdmin', [StrukturOrganisasiController::class, 'index'])->name('admin.strukturorganisasiAdmin');
    Route::get('/admin/strukturorganisasiAdmin/create', [StrukturOrganisasiController::class, 'create'])->name('admin.createstrukturorganisasiAdmin');
    Route::post('/admin/strukturorganisasiAdmin', [StrukturOrganisasiController::class, 'store'])->name('strukturorganisasiAdmin.store');
    Route::get('/admin/strukturorganisasiAdmin/edit/{id}', [StrukturOrganisasiController::class, 'edit'])->name('strukturorganisasiAdmin.edit');
    Route::delete('/admin/strukturorganisasiAdmin/{id}', [StrukturOrganisasiController::class, 'destroy'])->name('strukturorganisasiAdmin.destroy');
    Route::put('/admin/strukturorganisasiAdmin/update/{id}', [StrukturOrganisasiController::class, 'update'])->name('strukturorganisasiAdmin.update');

    //tupoksi damkar
    Route::get('/admin/tupoksiDamkarAdmin', [TupoksiDamkarController::class, 'index'])->name('admin.tupoksiDamkarAdmin');
    Route::get('/admin/tupoksiDamkarAdmin/create', [TupoksiDamkarController::class, 'create'])->name('admin.createtupoksiDamkarAdmin');
    Route::post('/admin/tupoksiDamkarAdmin', [TupoksiDamkarController::class, 'store'])->name('tupoksiDamkarAdmin.store');
    Route::get('/admin/tupoksiDamkarAdmin/edit/{id}', [TupoksiDamkarController::class, 'edit'])->name('tupoksiDamkarAdmin.edit');
    Route::delete('/admin/tupoksiDamkarAdmin/{id}', [TupoksiDamkarController::class, 'destroy'])->name('tupoksiDamkarAdmin.destroy');
    Route::put('/admin/tupoksiDamkarAdmin/update/{id}', [TupoksiDamkarController::class, 'update'])->name('tupoksiDamkarAdmin.update');

    //tupoksi bpbd
    Route::get('/admin/tupoksiBPBDAdmin', [TupoksiBPBDController::class, 'index'])->name('admin.tupoksiBPBDAdmin');
    Route::get('/admin/tupoksiBPBDAdmin/create', [TupoksiBPBDController::class, 'create'])->name('admin.createtupoksiBPBDAdmin');
    Route::post('/admin/tupoksiBPBDAdmin', [TupoksiBPBDController::class, 'store'])->name('tupoksiBPBDAdmin.store');
    Route::get('/admin/tupoksiBPBDAdmin/edit/{id}', [TupoksiBPBDController::class, 'edit'])->name('tupoksiBPBDAdmin.edit');
    Route::delete('/admin/tupoksiBPBDAdmin/{id}', [TupoksiBPBDController::class, 'destroy'])->name('tupoksiBPBDAdmin.destroy');
    Route::put('/admin/tupoksiBPBDAdmin/update/{id}', [TupoksiBPBDController::class, 'update'])->name('tupoksiBPBDAdmin.update');

    //tupoksi satpolpp
    Route::get('/admin/tupoksiSATPOLPPAdmin', [TupoksiSATPOLPPController::class, 'index'])->name('admin.tupoksiSATPOLPPAdmin');
    Route::get('/admin/tupoksiSATPOLPPAdmin/create', [TupoksiSATPOLPPController::class, 'create'])->name('admin.createtupoksiSATPOLPPAdmin');
    Route::post('/admin/tupoksiSATPOLPPAdmin', [TupoksiSATPOLPPController::class, 'store'])->name('tupoksiSATPOLPPAdmin.store');
    Route::get('/admin/tupoksiSATPOLPPAdmin/edit/{id}', [TupoksiSATPOLPPController::class, 'edit'])->name('tupoksiSATPOLPPAdmin.edit');
    Route::delete('/admin/tupoksiSATPOLPPAdmin/{id}', [TupoksiSATPOLPPController::class, 'destroy'])->name('tupoksiSATPOLPPAdmin.destroy');
    Route::put('/admin/tupoksiSATPOLPPAdmin/update/{id}', [TupoksiSATPOLPPController::class, 'update'])->name('tupoksiSATPOLPPAdmin.update');

    //kontak
    Route::get('/admin/kontakAdmin', [KontakController::class, 'index'])->name('admin.kontakAdmin');
    Route::post('/admin/kontakAdmin', [KontakController::class, 'store'])->name('kontakAdmin.store');

    //dokumen publik
    Route::get('/admin/dokumenPublikAdmin', [DokumenPublikController::class, 'index'])->name('admin.dokumenPublikAdmin');
    Route::get('/admin/dokumenPublikAdmin/create', [DokumenPublikController::class, 'create'])->name('admin.createdokumenPublikAdmin');
    Route::post('/admin/dokumenPublikAdmin', [DokumenPublikController::class, 'store'])->name('dokumenPublikAdmin.store');
    Route::get('/admin/dokumenPublikAdmin/edit/{id}', [DokumenPublikController::class, 'edit'])->name('dokumenPublikAdmin.edit');
    Route::delete('/admin/dokumenPublikAdmin/{id}', [DokumenPublikController::class, 'destroy'])->name('dokumenPublikAdmin.destroy');
    Route::put('/admin/dokumenPublikAdmin/update/{id}', [DokumenPublikController::class, 'update'])->name('dokumenPublikAdmin.update');
});




Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::post('/kegiatan/store', [KegiatanController::class, 'store'])->name('kegiatan.store');
Route::get('/kegiatan/edit/{id}', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
Route::post('/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
Route::delete('/kegiatan/destroy/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
Route::put('/kegiatan/update/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
