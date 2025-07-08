<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Ejercicio 2

// a)
Route::post('ejercicio2/a', function(Request $request) {
    return Response::json([
        "name" => $request->get('name'),
        "description" => $request->get('description'),
        "price" => $request->get('price')
    ]);
});

// b)
Route::post('ejercicio2/b', function (Request $request) {
    if($request->get('price') < 0) {
        return Response::json([
            "message" => "Price can't be less than 0"
        ])->setStatusCode(422);
    } else {
        return Response::json([
            "name" => $request->get('name'),
            "description" => $request->get('description'),
            "price" => $request->get('price')
        ]);
    }
});

// c)
Route::post('/ejercicio2/c', function (Request $request) {

    $discounts = [
        "SAVE5" => 5,
        "SAVE10" => 10,
        "SAVE15" => 15
    ];

    $discount = $discounts[$request->query('discount')] ?? 0;
    $newPrice = $request->get('price') - (($request->get('price') * $discount) / 100);

    return Response::json([
        "name" => $request->get('name'),
        "description" => $request->get('description'),
        "price" => $newPrice,
        "discount" => $discount
    ]);
});

