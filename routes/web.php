<?php
use App\Http\Controllers\FivegateAuthController;
use App\Http\Controllers\FivegateDashboardController;
use App\Http\Controllers\CaptureRequestController;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Route;

Route::get('/', [FivegateAuthController::class, 'home'])->name('home');
Route::post('/login', [FivegateAuthController::class, 'login'])->name('fivegate.login');
Route::post('/logout', [FivegateAuthController::class, 'logout'])->name('fivegate.logout');

Route::middleware('fivegate.auth')->group(function () {
    Route::get('/dashboard', [FivegateDashboardController::class, 'index'])->name('fivegate.dashboard');
    Route::get('/dashboard/live-data', [FivegateDashboardController::class, 'liveData'])->name('fivegate.dashboard.live');
    Route::get('/capture/pending', [CaptureRequestController::class, 'pending'])->name('fivegate.capture.pending');
    Route::post('/capture/{id}/complete', [CaptureRequestController::class, 'complete'])->name('fivegate.capture.complete');
    Route::post('/pengguna', [FivegateDashboardController::class, 'storePengguna'])->name('fivegate.pengguna.store');
    Route::delete('/pengguna/{uid}', [FivegateDashboardController::class, 'destroyPengguna'])->name('fivegate.pengguna.destroy');
    Route::post('/pengguna-tidak-dikenal/{id}/daftarkan', [FivegateDashboardController::class, 'registerUnknown'])->name('fivegate.unknown.register');
    Route::delete('/pengguna-tidak-dikenal/{id}', [FivegateDashboardController::class, 'destroyUnknown'])->name('fivegate.unknown.destroy');
    Route::post('/history-akses', [FivegateDashboardController::class, 'storeHistoryAkses'])->name('fivegate.history.store');
    Route::delete('/history-akses/{id}', [FivegateDashboardController::class, 'destroyHistoryAkses'])->name('fivegate.history.destroy');
});

Route::get('/test-mongo', function () {
    $pengguna = Pengguna::firstOrCreate(
        ['uid' => '1B9J8C'],
        ['nama' => 'Testing']
    );

    return $pengguna;
});
