<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Support\FrameTemplates;
use App\Models\Filter;

 Route::get('/camera', function () {
     return view('camera.index');
 });

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Controllers\Admin\FilterController;
use App\Http\Controllers\Admin\FrameController;

// Halaman Utama (Bisa diakses bebas, ada tombol Login di pojok kanan)
//Route::get('/', function () {
  //  return view('user.dashboard');
//})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Khusus User yang Sudah Login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/photo/download/{id}', [PhotoController::class, 'download'])->name('photo.download');
});

// Route Khusus Admin (Dilindungi EnsureAdmin)
Route::middleware(['auth', EnsureAdmin::class])
->prefix('admin')->name('admin.')->group(function () {
Route::get('/dashboard', function () {
    $totalFrame    = \App\Models\Frame::count();
    $totalFilter   = \App\Models\Filter::count();
    $totalPengguna = \App\Models\User::count();

    // Frame yang belum punya posisi foto tidak tampil di website
    $frameBelumDiatur = \App\Models\Frame::where(function ($q) {
        $q->whereNull('slots')->orWhereNull('width');
    })->count();

    $frameTerbaru  = \App\Models\Frame::latest()->take(4)->get();
    $filterTerbaru = \App\Models\Filter::latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'totalFrame',
        'totalFilter',
        'totalPengguna',
        'frameBelumDiatur',
        'frameTerbaru',
        'filterTerbaru'
    ));
})->name('dashboard');

    // Kelola Filter
    Route::resource('filters', FilterController::class);

    // Kelola Frame
Route::resource('frames', FrameController::class);
});

// Route Khusus Admin (Dilindungi EnsureAdmin)
/*Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});*/

 // ===============================
// BAGIAN USER (FRONTEND)
// ===============================

// Halaman pertama: landing lotus
Route::view('/', 'user.landing-whimsybooth')->name('landing.whimsybooth');

// Home
Route::get('/home', function () {
    return view('user.home', [
        'templates' => FrameTemplates::all(),
    ]);
})->name('home');

// Simpan frame pilihan
Route::post('/studio/choose-frame', function (Request $request) {

    $allowed = FrameTemplates::ids();

    // Cadangan selama belum ada frame di database
    if (empty($allowed)) {
        $allowed = [
            'garden', 'fairy-whispers', 'sweet-memories', 'blush-petals',
            'dummy-1', 'dummy-2', 'dummy-3',
        ];
    }

    $validated = $request->validate([
        'frame_id' => ['required', 'string', Rule::in($allowed)],
    ]);

    session(['wb_selected_frame' => $validated['frame_id']]);

    return redirect()->route('studio');

})->name('studio.choose-frame');

// Halaman studio
Route::get('/studio', function () {

    $selectedFrameId = session('wb_selected_frame');

    if (!$selectedFrameId) {
        return redirect()
            ->route('home')
            ->with('warning', 'Silakan pilih frame terlebih dahulu.');
    }

    return view('user.studio', [
        'selectedFrameId' => $selectedFrameId,
        'templates'       => FrameTemplates::all(),
        'filters'         => Filter::orderBy('id')->get(),
    ]);

})->name('studio');

Route::get('/download', function () {
    return view('user.download', [
        'templates' => FrameTemplates::all(),
    ]);
})->name('download');