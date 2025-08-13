<?php
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\ProfileController;
use Faker\Provider\ar_EG\Company;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/intern/create', [InternController::class, 'create'])->name('intern.create');
    Route::post('/intern/store', [InternController::class, 'store'])->name('intern.store');
    Route::get('/intern', [InternController::class, 'index'])->name('intern.index');
    Route::get('/intern/edit/{id}', [InternController::class, 'edit'])->name('intern.edit');
    Route::post('/intern/update/{id}', [InternController::class, 'update'])->name('intern.update');    
});

require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/store', [CompanyController::class, 'store'])->name('company.store');
    Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
    Route::get('/company/edit/{id}', [CompanyController::class, 'edit'])->name('company.edit');
    Route::post('/company/update/{id}', [CompanyController::class, 'update'])->name('company.update');    
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/college/create', [CollegeController::class, 'create'])->name('college.create');
    Route::post('/college/store', [CollegeController::class, 'store'])->name('college.store');
    Route::get('/college', [CollegeController::class, 'index'])->name('college.index');
    Route::get('/college/edit/{id}', [CollegeController::class, 'edit'])->name('college.edit');
    Route::post('/college/update/{id}', [CollegeController::class, 'update'])->name('college.update');    
});


