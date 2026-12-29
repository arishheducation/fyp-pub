<?php

use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminLoanController;
use App\Http\Controllers\Admin\AdminMaintenanceController;
use App\Http\Controllers\Admin\AdminQrCodeController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LabAppointmentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TutorialController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Official UPSI / PUB Landing Page (Muka Hadapan Rasmi)
Route::get('/', function () {
    return view('landing');
})->name('home');

// Direct entry point into the PUB Application (role-based redirect)
Route::get('/pub', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return Auth::user()->isAdmin() ? redirect()->route('admin.dashboard') : redirect()->route('dashboard');
})->name('pub.entry');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Admin Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::get('/admin/register', [AuthController::class, 'showAdminRegisterForm'])->name('admin.register');
Route::post('/admin/register', [AuthController::class, 'adminRegister'])->name('admin.register.post');
Route::get('/auth/mydigital-id/redirect', [AuthController::class, 'redirectToMyDigitalId'])->name('login.mydigitalid.redirect');
Route::post('/auth/mydigital-id/authenticate', [AuthController::class, 'loginWithMyDigitalId'])->name('login.mydigitalid');
Route::get('/quick-login/{userKey}', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Student / General Routes
Route::middleware('auth')->group(function () {
    // Student Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cari Alat
    Route::get('/cari-alat', [EquipmentController::class, 'index'])->name('equipments.index');
    Route::get('/alat/{id}', [EquipmentController::class, 'show'])->name('equipments.show');

    // Sudut Ilmu
    Route::get('/sudut-ilmu', [TutorialController::class, 'index'])->name('tutorials.index');
    Route::get('/sudut-ilmu/{id}', [TutorialController::class, 'show'])->name('tutorials.show');

    // QR Routing & Aliases
    Route::get('/equipments/{id}', [TutorialController::class, 'show'])->name('equipments.alias');
    Route::get('/equipment/{id}', [TutorialController::class, 'show'])->name('equipment.alias');

    // Imbas QR
    Route::get('/imbas-qr', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/imbas-qr/carian', [ScanController::class, 'searchByCode'])->name('scan.search');

    // Isi Borang (Temu Janji Penggunaan Makmal)
    Route::get('/isi-borang', [LabAppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/isi-borang', [LabAppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/isi-borang/{appointment}', [LabAppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Sejarah Pinjam Pelajar
    Route::get('/sejarah-pinjam', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/pinjaman', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/pinjaman/{id}/pulang', [LoanController::class, 'returnEquipment'])->name('loans.return');
    Route::post('/kredit/bayar-denda', [LoanController::class, 'payPenaltyFine'])->name('loans.pay-fine');

    // Tetapan Sistem, Profil & Bahasa
    Route::get('/tetapan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/tetapan/bahasa', [SettingController::class, 'updateLanguage'])->name('settings.language.update');
    Route::post('/tetapan/profil', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/tetapan/kata-laluan', [SettingController::class, 'updatePassword'])->name('settings.password.update');
});

// Protected Admin Console Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Direct /admin entry redirects cleanly to Admin Dashboard (prevents 404 on refresh/direct visit)
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');

    // 1. Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Pengesahan Pinjaman
    Route::get('/pengesahan', [AdminLoanController::class, 'index'])->name('loans.index');
    Route::match(['post', 'patch'], '/pengesahan/{id}/lulus', [AdminLoanController::class, 'approve'])->name('loans.approve');
    Route::match(['post', 'patch'], '/pengesahan/{id}/tolak', [AdminLoanController::class, 'reject'])->name('loans.reject');
    Route::match(['post', 'patch'], '/pengesahan/{id}/sahkan-pulang', [AdminLoanController::class, 'verifyReturn'])->name('loans.verify-return');
    Route::post('/pinjaman/{id}/peringatan-lewat', [AdminLoanController::class, 'sendOverdueReminder'])->name('loans.overdue-reminder');

    // 3. Sejarah & Rekod Pelajar
    Route::get('/rekod-pelajar', [AdminStudentController::class, 'index'])->name('students.index');
    Route::post('/rekod-pelajar/{id}/penalti', [AdminStudentController::class, 'deductCredit'])->name('students.deduct');
    Route::post('/rekod-pelajar/{id}/reset', [AdminStudentController::class, 'resetCredit'])->name('students.reset');

    // 4. Pengurusan Inventori & Stok
    Route::get('/inventori', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventori', [AdminInventoryController::class, 'store'])->name('inventory.store');
    Route::post('/inventori/{id}/toggle-status', [AdminInventoryController::class, 'toggleStatus'])->name('inventory.toggle-status');
    Route::post('/inventori/{id}/status', [AdminInventoryController::class, 'setStatus'])->name('inventory.set-status');
    Route::post('/inventori/{id}/kemaskini', [AdminInventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventori/{id}', [AdminInventoryController::class, 'destroy'])->name('inventory.destroy');

    // 5. Pusat Kod QR (QR Code Generator)
    Route::get('/pusat-qr', [AdminQrCodeController::class, 'index'])->name('qrcode.index');
    Route::get('/pusat-qr/cetak', [AdminQrCodeController::class, 'printAll'])->name('qrcode.print');

    // 6. Pengurusan & Kelulusan Borang Temu Janji Makmal (Cik Mazlan / Admin)
    Route::match(['post', 'patch'], '/temu-janji/{appointment}/lulus', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::match(['post', 'patch'], '/temu-janji/{appointment}/tolak', [AdminAppointmentController::class, 'reject'])->name('appointments.reject');
    Route::get('/temu-janji/{appointment}/pdf', [AdminAppointmentController::class, 'pdf'])->name('appointments.pdf');

    // 7. Tetapan Konsol Pentadbir (Khusus AdminLayout)
    Route::get('/tetapan', [SettingController::class, 'adminIndex'])->name('settings.index');
    Route::post('/tetapan/bahasa', [SettingController::class, 'updateLanguage'])->name('settings.language.update');
    Route::post('/tetapan/profil', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/tetapan/kata-laluan', [SettingController::class, 'updatePassword'])->name('settings.password.update');

    // 8. Selenggaraan Alat — Borang Semakan Peralatan Makmal (JF/MB-10)
    Route::get('/selenggaraan', [AdminMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/selenggaraan', [AdminMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::match(['put', 'patch', 'post'], '/selenggaraan/{inspection}', [AdminMaintenanceController::class, 'update'])->name('maintenance.update');
    Route::delete('/selenggaraan/{inspection}', [AdminMaintenanceController::class, 'destroy'])->name('maintenance.destroy');
    Route::get('/selenggaraan/{inspection}/pdf', [AdminMaintenanceController::class, 'pdf'])->name('maintenance.pdf');
});

// Safe web fallback for stray deep-link URLs
Route::fallback(function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return redirect()->route('home');
});
