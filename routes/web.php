<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware("guest")->group(function(){
    // show login form
    Route::get("/login", [AuthController::class, "loginForm"])->name("login");

    //login the user
    Route::post("/login", [AuthController::class, "login"])->name("auth.login");

    // show register form
    Route::get("/register", [AuthController::class, "showRegister"])->name("registerForm");

    // store user / register user
    Route::post("/register", [AuthController::class, "register"])->name("register.store");

});


// group routes for auth only
Route::middleware("auth")->group(function(){
        // logout route
        Route::post("/logout", [AuthController::class, "logout"])->name("logout");

        Route::get("/", [ProductController::class, "index"])->name("products.index");

        // show create product form path
        Route::get("/create", [ProductController::class, "create"])->middleware('auth')->name("products.create");

        // sending form data to this url
        Route::post("/store", [ProductController::class, "store"])->name("products.store");

        // delete a product
        Route::delete("/products/{product}", [ProductController::class, "destroy"])->name("products.destroy");

        // show update form
        Route::get("/product/edit/{product}", [ProductController::class, "edit"] )->name("products.edit");

        // store/updated product data
        Route::put("/product/update/{product}", [ProductController::class, "update"])->name("products.update");
});






