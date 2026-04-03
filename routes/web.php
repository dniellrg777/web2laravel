<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
#ai
use App\Http\Controllers\AIController;

Route::post('/ai', [AIController::class, 'tanya'])->middleware('auth');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/produk', function () {
    return view('produk');
})->middleware(['auth']);

Route::get('/test-ai', function () {
    return app(App\Http\Controllers\AIController::class)->tanya(
        new Illuminate\Http\Request(['message' => 'hari ini ada apa'])
    );
});

Route::get('/users', function () {
    return \App\Models\User::all();
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

Route::post('/upload', function(Request $request){
    $path = $request->file('file')->store('materi','public');

    DB::table('materi')->insert([
        'judul' => $request->judul,
        'file' => $path
    ]);

    return back();
});

Route::get('/dashboard', function () {

    $jadwal = DB::table('jadwal')->get();
    $tugas = DB::table('tugas')->get();
    $materi = DB::table('materi')->get();

    return view('dashboard', compact('jadwal', 'tugas', 'materi'));

})->middleware(['auth'])->name('dashboard');

Route::get('/cari/{tanggal}', function($tanggal){
    $jadwal = DB::table('jadwal')->where('tanggal',$tanggal)->get();
    $tugas = DB::table('tugas')->where('deadline',$tanggal)->get();

    return response()->json([
        'jadwal'=>$jadwal,
        'tugas'=>$tugas
    ]);
});

Route::middleware('auth')->get('/jadwal', function() {
    $jadwal = DB::table('jadwal')->get();
    return view('jadwal', compact('jadwal'));
})->name('jadwal');


/* PROFILE ROUTES */
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

use Illuminate\Support\Facades\Http;

Route::get('/ambil-berita', function () {
    $apiKey = '53c1233e04eb4c6791e1173fcc08237f';
    $response = Http::get("https://newsapi.org/v2/top-headlines", [
        'sources' => 'google-news-id',
        'apiKey' => $apiKey,
    ]);
    $data = $response->json();

    // Jika kosong atau error, ambil berita Teknologi Global sebagai cadangan
    if (!isset($data['articles']) || count($data['articles']) == 0) {
        $response = Http::get("https://newsapi.org/v2/top-headlines", [
            'category' => 'technology',
            'language' => 'en',
            'apiKey' => $apiKey,
        ]);
        return $response->json();
    }
    return $response->json();
});


use App\Http\Controllers\MateriController;
require __DIR__.'/auth.php';    