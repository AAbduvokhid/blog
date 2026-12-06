<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/posts", [PostController::class, "index"])->name("posts.index");

Route::middleware("auth")->group(function () {
    Route::get("/posts/create", [PostController::class, "create"])->name("posts.create")->middleware("auth");
    Route::post("/posts/{post}/comment", [CommentController::class, "store"])->name("comments.store");
    Route::get("posts/{post}/edit", [PostController::class, "edit"])->name("posts.edit");
    Route::put("posts/{post}/update", [PostController::class, "update"])->name("posts.update");
    Route::delete("/posts/{post}", [PostController::class, "destroy"])->name("posts.destroy");
    Route::post("/posts", [PostController::class, "store"])->name("posts.store");
    Route::post("/logout", [AuthController::class, "logout"])->name("logout");
});

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::middleware("guest")->group(function () {
    Route::get("/login", [AuthController::class, "showLogin"])->name("login");
    Route::post("/login", [AuthController::class, "login"])->name("login.store");
    Route::post("/register", [AuthController::class, "register"])->name("register.store");
    Route::get("/register", [AuthController::class, "showRegister"])->name("register");
});

