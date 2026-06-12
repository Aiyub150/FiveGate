<?php

use App\Http\Controllers\HistoryAksesController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RfidAccessController;
use Illuminate\Support\Facades\Route;

Route::post('/rfid/access', [RfidAccessController::class, 'store']);

Route::get('/pengguna', [PenggunaController::class, 'index']);
Route::post('/pengguna', [PenggunaController::class, 'store']);
Route::get('/pengguna/{uid}', [PenggunaController::class, 'show']);
Route::put('/pengguna/{uid}', [PenggunaController::class, 'update']);
Route::patch('/pengguna/{uid}', [PenggunaController::class, 'update']);
Route::delete('/pengguna/{uid}', [PenggunaController::class, 'destroy']);

Route::get('/history-akses', [HistoryAksesController::class, 'index']);
Route::post('/history-akses', [HistoryAksesController::class, 'store']);
Route::get('/history-akses/{id}', [HistoryAksesController::class, 'show']);
Route::put('/history-akses/{id}', [HistoryAksesController::class, 'update']);
Route::patch('/history-akses/{id}', [HistoryAksesController::class, 'update']);
Route::delete('/history-akses/{id}', [HistoryAksesController::class, 'destroy']);
