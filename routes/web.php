<?php

use App\Http\Controllers\Pendamping\PatientController;
use App\Http\Controllers\Pendamping\ServiceRequestController;
use App\Http\Controllers\Pendamping\VisitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', function () {
        return view('petugas.dashboard');
    })->name('petugas.dashboard');
});

Route::middleware(['auth', 'role:pendamping'])->prefix('pendamping')->name('pendamping.')->group(function () {
    Route::get('/dashboard', function () {
        return view('pendamping.dashboard');
    })->name('dashboard');

    Route::resource('pasien', PatientController::class)
        ->parameters(['pasien' => 'patient']);

    Route::resource('kunjungan', VisitController::class)
        ->except(['destroy'])
        ->parameters(['kunjungan' => 'visit']);
    Route::patch('kunjungan/{visit}/batal', [VisitController::class, 'cancel'])
        ->name('kunjungan.cancel');

    Route::post('kunjungan/{visit}/layanan', [ServiceRequestController::class, 'store'])
        ->name('kunjungan.layanan.store');
    Route::patch('layanan/{serviceRequest}/batal', [ServiceRequestController::class, 'cancel'])
        ->name('layanan.cancel');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
