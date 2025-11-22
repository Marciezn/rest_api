<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman UI
Route::get('/lingkaran', function () {
    return view('Lingkaran');
});

// API POST
Route::post('/api/lingkaran', function (Request $request) {
    $request->validate([
        'jari' => 'required|numeric'
    ]);

    $r = $request->jari;
    $luas = 3.14 * $r * $r;

    return response()->json([
        'Luas Lingkaran' => $luas
    ]);
});
