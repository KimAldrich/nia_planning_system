<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResolutionController;
use App\Http\Controllers\RpWsisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// // 1. MAIN DASHBOARD
// Route::get('/', function () {
//     // 1. Calculate Metrics
//     $total_resolutions = \App\Models\Resolution::count();

//     // Count projects that have passed ROW and moved to Contracts (or beyond)
//     $verified_projects = \App\Models\Resolution::whereIn('workflow_status', ['pending_contract', 'completed'])->count();

//     // Count projects currently sitting in an inbox needing review
//     $pending_reviews = \App\Models\Resolution::whereIn('workflow_status', [
//         'pending_rp',
//         'pending_row',
//         'rp_revision',
//         'row_revision'
//     ])->count();

//     // 2. Fetch Recent Activity (Last 5 encoded projects)
//     $recent_resolutions = \App\Models\Resolution::orderBy('created_at', 'desc')->take(5)->get();

//     return view('dashboard', compact('total_resolutions', 'verified_projects', 'pending_reviews', 'recent_resolutions'));
// })->name('dashboard');


// // 2. FEASIBILITY STUDY TEAM
// Route::prefix('feasibility')->name('resolutions.')->group(function () {
//     // TAB 2: Printing & Tracking (We'll make this the default dashboard)
//     Route::get('/', [App\Http\Controllers\ResolutionController::class, 'index'])->name('index');

//     // TAB 1: Encoding
//     Route::get('/encode', [App\Http\Controllers\ResolutionController::class, 'create'])->name('create');
//     Route::post('/encode', [App\Http\Controllers\ResolutionController::class, 'store'])->name('store');

//     // TAB 3: Submit BTOR & PIR
//     Route::get('/submit-reports', [App\Http\Controllers\ResolutionController::class, 'reports'])->name('reports');
//     Route::post('/submit-reports', [App\Http\Controllers\ResolutionController::class, 'storeReports'])->name('store_reports');

//     // Revisions
//     Route::get('/edit/{id}', [App\Http\Controllers\ResolutionController::class, 'edit'])->name('edit');
//     Route::put('/update/{id}', [App\Http\Controllers\ResolutionController::class, 'update'])->name('update');
// });


// // 3. R & P WSIS TEAM
// Route::prefix('rp-wsis')->name('rp_wsis.')->group(function () {
//     Route::get('/', [App\Http\Controllers\RpWsisController::class, 'index'])->name('index');
//     Route::get('/review/{id}', [App\Http\Controllers\RpWsisController::class, 'review'])->name('review');
//     Route::post('/review/{id}', [App\Http\Controllers\RpWsisController::class, 'process'])->name('process');

//     // NEW: Reviewing the Field Reports
//     Route::get('/review-reports/{id}', [App\Http\Controllers\RpWsisController::class, 'reviewReports'])->name('review_reports');
//     Route::post('/review-reports/{id}', [App\Http\Controllers\RpWsisController::class, 'processReports'])->name('process_reports');
// });


// // 5. CONTRACT MANAGEMENT TEAM
// Route::prefix('contracts')->name('contracts.')->group(function () {
//     Route::get('/', [App\Http\Controllers\ContractController::class, 'index'])->name('index');
// });

// // 5. RIGHT OF WAY TEAM
// Route::prefix('right-of-way')->name('row.')->group(function () {
//     Route::get('/', function () {
//         return "<h1 style='font-family:sans-serif; text-align:center; margin-top:50px;'>Right of Way Module (Coming Soon)</h1>";
//     })->name('index');
// });


// // 6. PROJECT COMPLETION REPORT (PCR) TEAM
// Route::prefix('pcr')->name('pcr.')->group(function () {
//     // The Main Dashboard (Inbox)
//     Route::get('/', [App\Http\Controllers\PcrController::class, 'index'])->name('index');

//     // The Encoding & Printing Routes   
//     Route::get('/{id}/encode', [App\Http\Controllers\PcrController::class, 'encode'])->name('encode');
//     Route::post('/{id}/encode', [App\Http\Controllers\PcrController::class, 'store'])->name('store');
//     Route::get('/{id}/print', [App\Http\Controllers\PcrController::class, 'print'])->name('print');
// });

// // 7. PROGRAMMING TEAM
// Route::prefix('programming')->name('programming.')->group(function () {
//     Route::get('/', [App\Http\Controllers\ProgrammingController::class, 'index'])->name('index');
//     Route::get('/{id}/upload', [App\Http\Controllers\ProgrammingController::class, 'upload'])->name('upload');
//     Route::post('/{id}/upload', [App\Http\Controllers\ProgrammingController::class, 'store'])->name('store');
// });



// Route::prefix('rp-wsis')->name('rp_wsis.')->group(function () {
//     Route::get('/', [RpWsisController::class, 'index'])->name('index');
//     Route::get('/review/{id}', [RpWsisController::class, 'review'])->name('review');
//     Route::post('/review/{id}', [RpWsisController::class, 'process'])->name('process');
// });



// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return redirect('/login'); });
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

// --- PROTECTED ROUTES (Must be logged in) ---
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\AuthController::class, 'dashboard'])->name('dashboard');

    // 1. FEASIBILITY TEAM (fs)
    Route::middleware(['role:fs'])->prefix('feasibility')->name('resolutions.')->group(function () {
        Route::get('/', [App\Http\Controllers\ResolutionController::class, 'index'])->name('index');
        Route::get('/encode', [App\Http\Controllers\ResolutionController::class, 'create'])->name('create');
        Route::post('/encode', [App\Http\Controllers\ResolutionController::class, 'store'])->name('store');
        Route::get('/submit-reports', [App\Http\Controllers\ResolutionController::class, 'reports'])->name('reports');
        Route::post('/submit-reports', [App\Http\Controllers\ResolutionController::class, 'storeReports'])->name('store_reports');
        Route::get('/edit/{id}', [App\Http\Controllers\ResolutionController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [App\Http\Controllers\ResolutionController::class, 'update'])->name('update');
    });

    // 2. R&P WSIS TEAM (rp_wsis)
    Route::middleware(['role:rp_wsis'])->prefix('rp-wsis')->name('rp_wsis.')->group(function () {
        Route::get('/', [App\Http\Controllers\RpWsisController::class, 'index'])->name('index');
        Route::get('/review/{id}', [App\Http\Controllers\RpWsisController::class, 'review'])->name('review');
        Route::post('/review/{id}', [App\Http\Controllers\RpWsisController::class, 'process'])->name('process');
    });

    // 3. PROGRAMMING TEAM (programming)
    Route::middleware(['role:programming'])->prefix('programming')->name('programming.')->group(function () {
        Route::get('/', [App\Http\Controllers\ProgrammingController::class, 'index'])->name('index');
        Route::get('/{id}/upload', [App\Http\Controllers\ProgrammingController::class, 'upload'])->name('upload');
        Route::post('/{id}/upload', [App\Http\Controllers\ProgrammingController::class, 'store'])->name('store');
    });

    // 4. CONTRACT MANAGEMENT TEAM (contracts)
    Route::middleware(['role:contracts'])->prefix('contracts')->name('contracts.')->group(function () {
        Route::get('/', [App\Http\Controllers\ContractController::class, 'index'])->name('index');
    });

    // 5. PCR TEAM (pcr)
    Route::middleware(['role:pcr'])->prefix('pcr')->name('pcr.')->group(function () {
        Route::get('/', [App\Http\Controllers\PcrController::class, 'index'])->name('index');
        Route::get('/{id}/encode', [App\Http\Controllers\PcrController::class, 'encode'])->name('encode');
        Route::post('/{id}/encode', [App\Http\Controllers\PcrController::class, 'store'])->name('store');
        Route::get('/{id}/print', [App\Http\Controllers\PcrController::class, 'print'])->name('print');
    });

    // 3. RIGHT OF WAY TEAM (row)
    Route::middleware(['role:row'])->prefix('row')->name('row.')->group(function () {
        Route::get('/', [App\Http\Controllers\RowController::class, 'index'])->name('index');
        Route::post('/process/{id}', [App\Http\Controllers\RowController::class, 'process'])->name('process');
    });
});