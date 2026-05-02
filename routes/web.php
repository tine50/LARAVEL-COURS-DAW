<?php

use App\Http\Controllers\PhotoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Laravel';
});


Route::get('/text', function () {
    return 'Laravel 13';
});

Route::get('/courses', function() {
    return 'Affichage de la liste des cours';
});

// Paramétre Obligatoire
Route::get('/student/{id}', function(string $id) {
    return "Etudiant $id";
})->whereNumber('id')->name("student.show");

Route::put('student/{id}', function(string $id){
    return "Mise à jour";
})->name('student.edit');

// Parametre Optionnel
Route::get('/hello/{name?}', function(?string $name = "Abdou") {
    return "Hello $name";
})->whereAlpha('name');


Route::get('/dashboard', function() {
    return 'Affichage du dashboard';
})->name('dash');

Route::get('/salutation', function() {
    return view('salutation');
});

Route::get('/welcome', function() {
    return view('welcome', [
        'title' => 'Bienvenue',
        'teacher' => 'Saliou'
    ]);
});


Route::get('/students/{id}', function(string $id) {
    return view('students.show',
    [
        'student' => [
            'id' => $id,
            'name' => 'Niass',
            'email' => 'niass@gmail.com'
        ]
    ]);
});



Route::get('/courses/weekend', function() {
    return view('courses.index', [
        'isWeekend' => false,
    ]);
});


Route::get('/courses/list', function() {
    return view('courses.list', [
        'courses' => [
            'Laravel',
            'Django',
            'Python',
            'SQL'
        ]
    ]);
});


Route::prefix('admin')
    ->name('admin')
    ->group(function() {

        Route::get('/login', function() {
            return "Affichage de la page login";
        });

        Route::get('/register', function() {
            return "Affichage de la page de register";
        });

        Route::get('/logout', function() {
            return "Bouton deconnexion";
        });
    }
);


Route::get('/user/{id}', [UserController::class, 'show']);


Route::get('photos/popular', [PhotoController::class, 'popular']);
Route::resource('photos', PhotoController::class);
