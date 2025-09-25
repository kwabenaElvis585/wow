<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pages;
use App\Http\Controllers\CustomizePages;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VisitorsControllers;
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

/*Route::get('/', function () {
    return 'ready to go!L:)';
});*/
Route::get('/',[Pages::class,'index']);
Route::get('/client/{organization_url}', [Pages::class, 'client']);
Route::get('/login',[Pages::class,'login'])->name('login');
Route::post('/login',[Pages::class,'authenticate'])->name('login.post');
Route::get('/registration',[Pages::class,'registration'])->name('registration');
Route::post('/registration',[Pages::class,'storeRegistration'])->name('registration.post');
Route::view('/info','info');

Route::middleware('auth')->group(function () {
    Route::get('/visitors', [VisitorsControllers::class, 'index'])->name('visitors'); // alias for visitors.index
    Route::get('/visitors', [VisitorsControllers::class, 'index'])->name('visitors.index');
     Route::get('/visitors/chart', [VisitorsControllers::class, 'chartAnalysis'])->name('visitors.chart');
    Route::get('/visitors/export-csv', [VisitorsControllers::class, 'csv'])->name('visitors.csv');
    Route::get('/dashboard', [Pages::class, 'dashboard'])->name('dashboard');
    Route::get('/versionhistory', [Pages::class, 'versionhistory'])->name('versionhistory');
    Route::post('/customize-page', [CustomizePages::class, 'create'])->name('customize-page.create');
    Route::post('/logo', [Pages::class, 'logo'])->name('logo');
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});
