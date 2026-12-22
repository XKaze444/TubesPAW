<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\PekerjaHistoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CatApiController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\WorkerRatingController;
use App\Http\Controllers\BoardingRoomController;
use App\Http\Controllers\GroomingServiceController;


Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware(['auth', 'role:pengguna|admin'])
    ->prefix('pengguna')
    ->name('pengguna.')
    ->group(function () {
        Route::get('tickets/penitipan/create', [TicketController::class, 'createBoarding'])->name('tickets.boarding.create');
        Route::post('tickets/penitipan', [TicketController::class, 'storeBoarding'])->name('tickets.boarding.store');

        Route::get('tickets/{ticket}/bayar', [PaymentController::class, 'show'])->name('tickets.pay');
        Route::post('tickets/{ticket}/bayar', [PaymentController::class, 'pay'])->name('tickets.pay.store');

        Route::get('history', [HistoryController::class, 'index'])->name('history.index');
        
        Route::post('tickets/{ticket}/review', [ReviewController::class, 'store'])
            ->middleware('role:pengguna')
            ->name('tickets.review.store');
        Route::patch('tickets/{ticket}/batal', [TicketController::class, 'cancel'])->name('tickets.cancel');
        Route::resource('tickets', TicketController::class);
        Route::resource('cats', CatController::class)->except('show');
        Route::get('/cat-api', [CatApiController::class, 'index'])->name('cat-api.index');
Route::get('/cat-api/breed/{id}', [CatApiController::class, 'breed'])->name('cat-api.breed');
    });
    

Route::middleware('auth')->group(function () {

    // Semua user yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('latest', [NotificationController::class, 'latest'])->name('latest');
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('read-all', [NotificationController::class, 'readAll'])->name('read-all');
    Route::get('{id}', [NotificationController::class, 'open'])->whereUuid('id')->name('open');
    Route::post('{id}/read', [NotificationController::class, 'read'])->whereUuid('id')->name('read');
});
Route::get('/article', [ArticleController::class, 'index'])
    ->name('article');
    Route::view('/about', 'about')
    ->middleware('role:pengguna|admin')
    ->name('about');
    Route::view('/wash-now', 'wash-now')->name('wash-now');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

Route::get('/profile/edit', [ProfileController::class, 'edit'])
    ->name('profile.edit');

Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');

Route::delete('/profile', [ProfileController::class, 'destroy'])
    ->middleware('throttle:6,1')
    ->name('profile.destroy');
    // Nanti bisa ditambahkan:
    // Route::get('/profile/edit', ...)->name('profile.edit');
});

// Hanya admin
Route::middleware('role:admin')->group(function () {
    Route::resource('roles', RoleController::class);

    Route::post('roles/{role}/move/{direction}', [RoleController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('roles.move');

    Route::resource('pengguna', PenggunaController::class)
        ->parameters(['pengguna' => 'user']);

    Route::view('/show', 'show')->name('show');

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('transaksi', [ReportController::class, 'transaksi'])->name('transaksi');
        Route::get('transaksi/pdf', [ReportController::class, 'transaksiPdf'])->name('transaksi.pdf');
        Route::get('tiket', [ReportController::class, 'tiket'])->name('tiket');
        Route::get('tiket/pdf', [ReportController::class, 'tiketPdf'])->name('tiket.pdf');
        Route::get('kinerja', [ReportController::class, 'kinerja'])->name('kinerja');
        Route::get('kinerja/pdf', [ReportController::class, 'kinerjaPdf'])->name('kinerja.pdf');
    });

    Route::resource('kelola-penitipan', BoardingRoomController::class)
    ->except('show')
    ->parameters(['kelola-penitipan' => 'room'])
    ->names('kelola-penitipan');

    Route::resource('kelola-grooming', GroomingServiceController::class)
    ->except('show')
    ->parameters(['kelola-grooming' => 'service'])
    ->names('kelola-grooming');

    
});

    // Admin dan pekerja
Route::middleware('role:admin|pekerja')->group(function () {
    Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');
});

Route::middleware('role:pekerja')->group(function () {
    Route::post('/todo/{ticket}/take', [TodoController::class, 'take'])->name('todo.take');
Route::get('pekerja/history', [PekerjaHistoryController::class, 'index'])
    ->middleware('role:pekerja') // samakan dengan middleware pekerja yang sudah ada
    ->name('pekerja.history');

Route::middleware('role:pekerja')->group(function () {
    Route::post('/todo/{ticket}/take', [TodoController::class, 'take'])->name('todo.take');
    Route::patch('/todo/{ticket}/status', [TodoController::class, 'updateStatus'])->name('todo.status');
    Route::get('/pekerja/history', [PekerjaHistoryController::class, 'index'])->name('pekerja.history');
});
    });


Route::middleware('role:admin')->group(function () {
    Route::get('/todo/{ticket}/edit', [TodoController::class, 'edit'])->name('todo.edit');
    Route::put('/todo/{ticket}', [TodoController::class, 'update'])->name('todo.update');
    Route::delete('/todo/{ticket}', [TodoController::class, 'destroy'])->name('todo.destroy');
    Route::patch('/todo/{ticket}/assign', [TodoController::class, 'assign'])->name('todo.assign');
});

Route::get('/todo/{ticket}', [TodoController::class, 'show'])
    ->name('todo.show');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Rating pekerja
Route::middleware(['auth', 'role:pekerja'])->group(function () {
    Route::get('/pekerja/ratings', [WorkerRatingController::class, 'index'])
        ->name('pekerja.ratings.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/laporan/tiket/export/csv', [ReportController::class, 'tiketCsv'])->name('laporan.export.csv');
    Route::get('/laporan/transaksi/export/csv', [ReportController::class, 'transaksiCsv'])->name('laporan.transaksi.csv');
});