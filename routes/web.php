<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
echo "halo nama saya ilham";
    //return view('welcome');
});

Route::get('/path1/path2/detail', function () {
echo "jalan gagak 16";
echo <br>;
    //return view('welcome');
});
