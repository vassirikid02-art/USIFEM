<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use  App\Http\Controllers\UsineController;
use App\Http\Controllers\FemmeController;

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

/* ROUTE VASSIRIKI */

// + Ma nouvelle route
Route::get('/acceuil', function () {
    return view('acceuil'); // affichera home.blade.php
})->name('acceuil');

Route::get('/Album', function () {
    return view('Album');
})->name('Album');

Route::get('/dashboard',function () {
    return view('dashboard');          //Afficher le dashboard
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/femme', function () {
    return view('femme');           //Afficher le formulaire d'ajout de femme 
})->middleware(['auth', 'verified'])->name('femme');

Route::get('/usine', function () { 
    return view('usine');           //Formulaire d'ajout d'usine 
})->middleware(['auth', 'verified'])->name('usine');

Route::get('/listeusine', function () {
    return view('listeusine');           //Liste des Usines 
})->middleware(['auth', 'verified'])->name('listeusine');

Route::get('/listefemme', function () {
    return view('listefemme');          //Liste des femmes
})->middleware(['auth', 'verified'])->name('listefemme');

//use Illuminate\Support\Facades\Route; 

Route::get('/usines/menu', function () {
    return view('usines.menu');
})->middleware(['auth', 'verified'])->name('usines.menu');

Route::get('/femmes', function () {
    return view('femmes.menu');
})->middleware(['auth', 'verified'])->name('femmes.menu');



Route::middleware('auth')->group(function () {
    Route::get('/usines', [UsineController::class, 'index'])->name('usines.index');
    Route::get('/usine/detail/{id}', [UsineController::class, 'show'])->name('usines.show');

    Route::get('/beneficiaires', [FemmeController::class, 'index'])->name('femmes.index');
    Route::get('/usines/create', [UsineController::class, 'index'])->name('usines.test');

    /*
    Route::get('/usines/create', function () {
    return view('usines.create');
      })->name('usines.create');
      */

Route::get('/femmes/create', function () {
    return view('femme.create');
})->name('femmes.create');
 
Route::resource('femmes', FemmeController::class);


});

/* ROUTE VASSIRIKI */

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('home');
/*

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::middleware('auth')->group(function () {
    Route::get('/usines/{id}', [App\Http\Controllers\UsineController::class, 'show'])->name('usines.show');

    // Liste des usines
    //Route::get('/usines', [App\Http\Controllers\UsineController::class, 'index'])->name('usines.index');

    // Détails
    Route::get('/usines/{id}', [App\Http\Controllers\UsineController::class, 'show'])->name('usines.show');

    // Store (formulaire)
    Route::get('/usines/create', [App\Http\Controllers\UsineController::class, 'create'])->name('usines.create');
    // Store (formulaire)
    Route::post('/usines/store', [App\Http\Controllers\UsineController::class, 'store'])->name('usines.store');

    // Modifier (formulaire)
    Route::get('/usines/{id}/edit', [App\Http\Controllers\UsineController::class, 'edit'])->name('usines.edit');

    // Mettre à jour
    Route::put('/usines/{id}', [App\Http\Controllers\UsineController::class, 'update'])->name('usines.update');

    // Supprimer
    Route::delete('/usines/{id}', [App\Http\Controllers\UsineController::class, 'destroy'])->name('usines.destroy');
    //Route::post('/usines/{id}', [App\Http\Controllers\UsineController::class, 'destroy'])->name('usines.destroy');
    });