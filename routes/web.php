<?php

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\{
    DashboardController,
};
use App\Http\Controllers\user\DetailLoginUntukDiIsiUCController;

use App\Http\Controllers\superadmin\{
    DashboardSuperAdminController,
    ApiWhatsappController,
    ManageTestimoniController,
    ManagePelangganController,
    ProfilController as ProfilSuperAdminController,
    BrandController,
};
use App\Http\Controllers\user\{
    PreviewController,
    LinkController,
    EditorController,
    IndexController,
    SkuyController,
    ProfilController,
    TestimoniController,
    PaketController,
};
use App\Http\Controllers\auth\{
    LoginController,
    RegisterController,
    GoogleController,
    ForgotPasswordController,
};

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

Route::get('/', function () {
    return redirect()->route('index');
});

Route::get('/run-superadmin', function () {
    Artisan::call('db:seed', [
        '--class' => 'SuperAdminSeeder'
    ]);

    return "SuperAdminSeeder has been create successfully!";
});

// Manual
Route::get('/xxx070503loginxxx', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/xxx070503loginxxx', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/xxx070503registerxxx', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/xxx070503registerxxx', [RegisterController::class, 'register']);



Route::group(['middleware' => ['role:superadmin']], function () {
    Route::get('/profil-superadmin', [ProfilSuperAdminController::class, 'index'])->name('profil-superadmin');
    Route::put('/profil-superadmin/update', [ProfilSuperAdminController::class, 'update'])->name('profil-superadmin.update');
    Route::get('/dashboard-superadmin', [DashboardSuperAdminController::class, 'index'])->name('dashboard-superadmin');

    // Data Akun UC
    Route::get('/data-uc', [\App\Http\Controllers\superadmin\DataController::class, 'index'])->name('data-uc.index');
    Route::delete('/data-uc/{id}', [\App\Http\Controllers\superadmin\DataController::class, 'destroy'])->name('data-uc.destroy');
});




Route::get('/pubg-mobile-global-topup', [IndexController::class, 'index'])->name('index');
Route::get('/beli/login-uc-112-xxx87613gyyy', [IndexController::class, 'detail'])->name('login.uc.112.xxx87613gyyy');

Route::post('/save-login-details', [DetailLoginUntukDiIsiUCController::class, 'store'])->name('save.login');
