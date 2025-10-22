 <?php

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










// + Ma nouvelle route
Route::get('/acceuil', function () {
    return view('acceuil'); // affichera home.blade.php
})->name('acceuil');
  

Route::get('/login', function () {
    return view('login');            //Route de la page de connexion
})->name('login');                                                                                                                

Route::get('/Album', function () {
    return view('Album');
})->name('Album');

Route::get('/dashboard',function () {
    return view('dashboard');          //Afficher le dashboard
})->name('dashboard');

Route::get('/femme', function () {
    return view('femme');           //Afficher le formulaire d'ajout de femme 
})->name('femme');

Route::get('/usine', function () { 
    return view('usine');           //Formulaire d'ajout d'usine 
})->name('usine');

Route::get('/listeusine', function () {
    return view('listeusine');           //Liste des Usines 
})->name('listeusine');

Route::get('/listefemme', function () {
    return view('listefemme');          //Liste des femmes
})->name('listefemme');

use Illuminate\Support\Facades\Route; 

Route::get('/usines', function () {
    return view('usines.menu');
})->name('usines.menu');

Route::get('/femmes', function () {
    return view('femmes.menu');
})->name('femmes.menu');




Route::get('/usines', [UsineController::class, 'index'])->name('usines.index');
Route::get('/usine/detail/{id}', [UsineController::class, 'show'])->name('usines.show');

Route::get('/beneficiaires', [FemmeController::class, 'index'])->name('femmes.index');


Route::get('/usines/create', [UsineController::class, 'index'])->name('usines.test');
/*Route::get('/', function () {
    return view('layouts.app'); // correspond à home.blade.php
});

Route::get('/myhome', function () {
    return view('myhome'); // affichera home.blade.php
})->name('myhome');

Route::get('/femmes/create', [FemmeController::class, 'create'])->name('femmes.create');

?>*/





