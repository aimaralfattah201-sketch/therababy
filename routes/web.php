<?php
use Illuminate\Support\Facades\Auth; 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('landing-page');
});


Route::middleware(['auth', 'verified'])->group(function () {
    // show the pengaturan page
    Route::get('/admin/pengaturan', [AdminController::class, 'pengaturan'])
        ->name('pengaturan.admin');

    // update profile
    Route::put('/admin/{id}', [AdminController::class, 'update'])
        ->name('admin.update');
});

Route::get('/about', function () {
    return view('about');
})->name('about');






Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/update', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
});


Route::get('/user/akun', function () {
    return view('user-panel.akun');
})->middleware(['auth', 'verified'])->name('user.akun');


Route::get('/user/layanan-bayi', function () {
    return view('user-panel.layanan-bayi');
})->middleware(['auth', 'verified'])->name('user.layanan.bayi');


Route::get('/user/layanan-balita', function () {
    return view('user-panel.layanan-balita');
})->middleware(['auth', 'verified'])->name('user.layanan.balita');

Route::get('/user/layanan-anak', function () {
    return view('user-panel.layanan-anak');
})->middleware(['auth', 'verified'])->name('user.layanan.anak');
Route::get('/user/riwayat', function () {
    return view('user-panel.riwayat-user');
})->middleware(['auth', 'verified'])->name('user.riwayat');

// Route::get('/admin/dashboard', function () {
//     return view('admin-panel.dashboard-admin');
// })->middleware(['auth', 'admin', 'verified'])->name('admin.dashboard');


Route::get('admin/ulasan-masuk', function () {
    return view('admin-panel.ulasan-masuk-admin');
})->middleware(['auth', 'verified'])->name('ulasan.masuk.admin');


// Route::get('admin/pengaturan', function () {
//     return view('admin-panel.pengaturan-admin');
// })->middleware(['auth', 'admin', 'verified'])->name('pengaturan.admin');

Route::get('admin/jadwal.pijat', function () {
    return view('admin-panel.jadwal-pijat-admin');
})->middleware(['auth', 'verified'])->name('jadwal.pijat');

route::get('admin/atur-layanan', function () {
    return view('admin-panel.atur-layanan-admin');
})->middleware(['auth', 'verified'])->name('admin.atur.layanan');


Route::get('/user/dashboard', function () {
    return view('user-panel.dashboard-users');
})->middleware(['auth', 'verified'])->name('user.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/login', function () {
    return view('login-register'); // ganti 'login' dengan nama blade kamu, misal 'auth.custom-login'
})->name('login')->middleware('guest');





require __DIR__.'/auth.php';
