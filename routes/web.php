<?php

use Illuminate\Support\Facades\Route;

// FlyNode live test page: which branch this is and which PHP extensions are loaded.
Route::get("/", fn () => response()->json([
    "page" => "SECOND-1",
    "php" => PHP_VERSION,
    "gmp" => extension_loaded("gmp"),
    "bcmath" => extension_loaded("bcmath"),
    "intl" => extension_loaded("intl"),
]));
