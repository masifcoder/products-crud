<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get("/", [ProductController::class, "index"])->name("products.index");

// show create product form path
Route::get("/create", [ProductController::class, "create"])->name("products.create");

// sending form data to this url
Route::post("/store", [ProductController::class, "store"])->name("products.store");

// delete a product
Route::delete("/products/{product}", [ProductController::class, "destroy"])->name("products.destroy");

// show update form
Route::get("/product/edit/{product}", [ProductController::class, "edit"] )->name("products.edit");

// store/updated product data
Route::put("/product/update/{product}", [ProductController::class, "update"])->name("products.update");
