<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Services\MikroTikService;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth::routes(['verify' => true]);

// Route::get('index/{locale}',[App\Http\Controllers\HomeController::class, 'lang']);
// Route::get('/', [App\Http\Controllers\HomeController::class, 'root'])->name('root');


// Route::get('{any}', [App\Http\Controllers\HomeController::class, 'index'])->name('index');

Route::get('/', [App\Http\Controllers\Controller::class, 'index'])->name('root');
Route::get('/list-merchant', [App\Http\Controllers\Controller::class, 'getMerchants'])->name('list.merchant');
// Route::get('/db-test', [App\Http\Controllers\Controller::class, 'index']);

Route::get('/mikrotik-test', function (MikroTikService $mikrotik) {
    $interfaces = $mikrotik->getInterfaces();
    if ($interfaces) {
        return response()->json([
            'status' => 'connected',
            'data' => $interfaces,
        ]);
    } else {
        return response()->json([
            'status' => 'failed',
            'message' => 'Gagal koneksi ke MikroTik',
        ], 500);
    }
});

Route::get('/ping-device/{merchantId}', [App\Http\Controllers\Controller::class, 'pingDevice']);
Route::post('/ping-device', [App\Http\Controllers\Controller::class, 'ping'])->name('ping.device');
Route::get('/browse', [App\Http\Controllers\Controller::class, 'browse']);
Route::get('/testftp', [App\Http\Controllers\Controller::class, 'testFtpConnection']);
Route::get('/getdata', [\App\Http\Controllers\Controller::class, 'testGetFiles']);
Route::get('/merchant/{id}/tanggal-merah', [\App\Http\Controllers\Controller::class, 'getTanggalMerah']);
Route::get('/cekuser', [\App\Http\Controllers\Controller::class, 'userTest']);
