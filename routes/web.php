<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

// route pour afficher les articles:
Route::get('/home', [\App\Http\Controllers\PostController::class,'index'])->name('home')->middleware('public.article');
//Route::get('/home', [\App\Http\Controllers\PostController::class,'index'])->name('home');


//route pour detaill d'un article par id
Route::get('/{id}', [
    PostController::class, 'show'
]) ->whereNumber('id');

// afficher formulaire d'ajout
Route::get('/add', [PostController::class, 'create'])
    ->name('add');

Route::post('/posts', [PostController::class, 'store'])->name('store');

//Route::get('/home', function () {
//    return redirect()->route('');
//});
//update
Route::get('/edit/{article}', [PostController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [PostController::class, 'save'])->name('save');


Route::get('/posts/{id}', [PostController::class, 'Delete'])->name('supprimer');
