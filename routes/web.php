<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $username = "hooriya";

    $fruits = [
        "Apple",
        "Banana",
        "Orange",
        "Mango"
    ];

    $isAdmin = true;

    $role = "admin";

    $product = [
        "name" => "Product 1",
        "price" => 100
    ];

    return view('home', compact(
        'username',
        'fruits',
        'isAdmin',
        'role',
        'product'
    ));
});