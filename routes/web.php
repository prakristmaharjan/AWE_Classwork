<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Route;



Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
require __DIR__.'/auth.php';

Route::get('/info', function () {
    return "Coming soon";
});

Route::get('/test', [TestController::class, 'index']);
Route::get('/test1', [TestController::class, 'testing']);


Route::middleware(['auth'])->group(function(){
    Route::get("/addbook",[BookController::class, "create"]);
    Route::post("/addbook",[BookController::class, "store"]);
    Route::get("/books/{id}/edit",[BookController::class,"edit"]);   
    Route::put("/books/{id}/edit",[BookController::class,"update"]); 
    Route::delete('/books/{id}/delete',[BookController::class, "destroy"]);

    Route::post("/logout",function(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect("/");
    })->name("logout");

    // Role management
    Route::get("/users",[UserController::class,"index"]);
    Route::put("/users/{id}/setrole",[UserController::class,"setRole"]);

});

// Getting data from the Database and using it in the blade
Route::get("/books",[BookController::class, "index"]);

// route wildcards


Route::get("/books/{id}",[BookController::class,"show"]);   


