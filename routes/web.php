<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\QuotaController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/informasi', [PublicController::class, 'informasi'])->name('informasi');
Route::get('/tarif', [PublicController::class, 'tarif'])->name('tarif');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');

Route::get('api/ketersediaan', [AvailabilityController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('ketersediaan');

Route::get('/booking', [BookingController::class, 'create'])->middleware('auth')->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store')->middleware(['auth', 'throttle:10,1']);

Route::get('/ticket/{booking:code}', [TicketController::class, 'show'])->name('ticket.show');
Route::post('/ticket/{booking:code}/pembayaran', [TicketController::class, 'uploadPembayaran'])
    ->name('ticket.pembayaran')->middleware(['auth', 'throttle:10,1']);
Route::post('/ticket/{booking:code}/batal', [BookingController::class, 'cancel'])
    ->name('ticket.batal')->middleware('auth');
Route::post('/ticket/{booking:code}/jadwal-ulang', [BookingController::class, 'reschedule'])
    ->name('ticket.reschedule')->middleware(['auth', 'throttle:5,1']);

Route::get('/tiket', [PublicController::class, 'tiketSaya'])->name('tiket-saya');
Route::middleware(['auth', 'role:customer'])->get('/akun', [AccountController::class, 'index'])->name('akun.index');
Route::get('/manifest.webmanifest', fn () => response()->make(
    file_get_contents(public_path('manifest.webmanifest')),
    200,
    ['Content-Type' => 'application/manifest+json'],
))->name('manifest');
Route::get('/sw.js', fn () => response()->make(
    file_get_contents(public_path('sw.js')),
    200,
    ['Content-Type' => 'application/javascript; charset=utf-8'],
))->name('sw');

Route::middleware('auth')->group(function () {
    Route::post('/push/subscribe', [PushController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushController::class, 'unsubscribe'])->name('push.unsubscribe');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/verifikasi', [AdminBookingController::class, 'verify'])->name('bookings.verify');
    Route::post('/bookings/{booking}/tolak', [AdminBookingController::class, 'reject'])->name('bookings.reject');

    Route::get('/kuota', [QuotaController::class, 'index'])->name('kuota.index');
    Route::post('/kuota', [QuotaController::class, 'update'])->name('kuota.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/unduh', [ReportController::class, 'csv'])->name('laporan.csv');

    Route::get('/master', [MasterDataController::class, 'index'])->name('master.index');
    Route::post('/pengaturan', [MasterDataController::class, 'updatePengaturan'])->name('pengaturan.update');
    Route::post('/master/tiket', [MasterDataController::class, 'storeTiket'])->name('master.tiket.store');
    Route::post('/master/tiket/{tiket}', [MasterDataController::class, 'updateTiket'])->name('master.tiket.update');
    Route::post('/master/tiket/{tiket}/hapus', [MasterDataController::class, 'destroyTiket'])->name('master.tiket.destroy');
    Route::post('/master/fasilitas', [MasterDataController::class, 'storeFasilitas'])->name('master.fasilitas.store');
    Route::post('/master/fasilitas/{fasilitas}', [MasterDataController::class, 'updateFasilitas'])->name('master.fasilitas.update');
    Route::post('/master/fasilitas/{fasilitas}/hapus', [MasterDataController::class, 'destroyFasilitas'])->name('master.fasilitas.destroy');
    Route::post('/master/galeri', [MasterDataController::class, 'storeGaleri'])->name('master.galeri.store');
    Route::post('/master/galeri/{galeri}/hapus', [MasterDataController::class, 'destroyGaleri'])->name('master.galeri.destroy');
    Route::post('/master/pengumuman', [MasterDataController::class, 'storePengumuman'])->name('master.pengumuman.store');
    Route::post('/master/pengumuman/{pengumuman}', [MasterDataController::class, 'updatePengumuman'])->name('master.pengumuman.update');
    Route::post('/master/pengumuman/{pengumuman}/hapus', [MasterDataController::class, 'destroyPengumuman'])->name('master.pengumuman.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
    Route::post('/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
    Route::post('/pengguna/{user}/hapus', [UserController::class, 'destroy'])->name('pengguna.destroy');
});

Route::middleware(['auth', 'role:operator,admin'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/', [OperatorController::class, 'index'])->name('index');
    Route::post('/scan-sync', [OperatorController::class, 'scanSync'])->name('scan-sync');
    Route::post('/fasilitas/{facility}', [OperatorController::class, 'updateFasilitas'])->name('fasilitas.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        $user = auth()->user();

        return redirect()->route(match ($user->role) {
            'admin' => 'admin.dashboard',
            'operator' => 'operator.index',
            default => 'akun.index',
        });
    })->name('dashboard');
});

Route::get('/cron/run', function (Request $request) {
    $secret = (string) config('app.cron_secret');

    abort_if($secret === '' || ! hash_equals($secret, (string) $request->query('token')), 403);

    Artisan::call('schedule:run');

    return response()->noContent();
})->middleware('throttle:12,1')->name('cron.run');

require __DIR__.'/auth.php';
