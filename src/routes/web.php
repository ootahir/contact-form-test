<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoriesController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ContactController::class, 'index']);
Route::post('/contacts/confirm', [ContactController::class, 'confirm']);
Route::post('/contacts', [ContactController::class, 'store']);

Route::middleware('auth')->group(function () {
	Route::get('/admin', [AdminController::class, 'index']);
	Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');
	Route::delete('/admin/contacts/{contact}', [AdminController::class, 'destroy'])->name('admin.contacts.destroy');
	Route::delete('/categories/{category}', [CategoriesController::class, 'destroy']);
	Route::get('/categories', function () {
		return redirect('/admin');
	});
	Route::get('/categories/create', [CategoriesController::class, 'create']);
	Route::post('/categories', [CategoriesController::class, 'store']);
});
