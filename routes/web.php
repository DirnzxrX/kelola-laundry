<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth','role:admin'])->group(function(){
    Route::resource('outlets', OutletController::class);
    Route::resource('pakets',PaketController::class);
    // members destroy restricted to admin; other members routes opened below for kasir
    Route::delete('members/{member}', [MemberController::class,'destroy'])->name('members.destroy');
    Route::resource('users',UserController::class)->except(['show']);
    Route::get('admin/laporan',[LaporanController::class,'index'])->name('admin.laporan.index');
    Route::get('admin/laporan/pdf',[LaporanController::class,'pdf'])->name('admin.laporan.pdf');
    Route::get('admin/activities',[ActivityController::class,'index'])->name('admin.activities.index');
    // Admin bisa tambah transaksi juga
    Route::get('admin/transaksi/create',[TransaksiController::class,'create'])->name('admin.transaksi.create');
    Route::post('admin/transaksi',[TransaksiController::class,'store'])->name('admin.transaksi.store');
    Route::get('admin/transaksi',[TransaksiController::class,'index'])->name('admin.transaksi.index');
    Route::get('admin/transaksi/history',[TransaksiController::class,'history'])->name('admin.transaksi.history');
    Route::get('admin/transaksi/{id}',[TransaksiController::class,'show'])->name('admin.transaksi.show');
    Route::get('admin/transaksi/{id}/print',[TransaksiController::class,'print'])->name('admin.transaksi.print');
    Route::put('admin/transaksi/{id}/status',[TransaksiController::class,'updateStatus'])->name('admin.transaksi.status');
    Route::put('admin/transaksi/{id}/payment',[TransaksiController::class,'updatePayment'])->name('admin.transaksi.payment');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Shared access for admin & kasir to manage customers (except destroy)
Route::middleware(['auth','role:admin|kasir'])->group(function(){
    Route::resource('members', MemberController::class)->except(['destroy']);
});

// Placeholder groups for kasir/owner specific routes
Route::middleware(['auth','role:kasir'])->prefix('kasir')->name('kasir.')->group(function(){
    Route::get('transaksi',[TransaksiController::class,'index'])->name('transaksi.index');
    Route::get('transaksi/history',[TransaksiController::class,'history'])->name('transaksi.history');
    Route::get('transaksi/create',[TransaksiController::class,'create'])->name('transaksi.create');
    Route::post('transaksi',[TransaksiController::class,'store'])->name('transaksi.store');
    Route::get('transaksi/{id}',[TransaksiController::class,'show'])->name('transaksi.show');
    Route::get('transaksi/{id}/print',[TransaksiController::class,'print'])->name('transaksi.print');
    Route::put('transaksi/{id}/status',[TransaksiController::class,'updateStatus'])->name('transaksi.status');
    Route::put('transaksi/{id}/payment',[TransaksiController::class,'updatePayment'])->name('transaksi.payment');
    Route::get('laporan',[LaporanController::class,'index'])->name('laporan.index');
    Route::get('laporan/pdf',[LaporanController::class,'pdf'])->name('laporan.pdf');
});

Route::middleware(['auth','role:owner|admin'])->prefix('owner')->name('owner.')->group(function(){
    Route::get('laporan',[LaporanController::class,'index'])->name('laporan.index');
    Route::get('laporan/pdf',[LaporanController::class,'pdf'])->name('laporan.pdf');
});