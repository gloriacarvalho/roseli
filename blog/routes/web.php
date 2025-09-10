<?php

use Illuminate\Support\Facades\Route;
$posts = [
    [ 'id' => 1, 'title' => 'Primeiro Post', 'content' => 'Conteúdo do meu primeiro post.' ],
    [ 'id' => 2, 'title' => 'Aprendendo Laravel', 'content' => 'Laravel é um framework incrível para
    PHP.' ],
    ];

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

//Route::get('/', function () {
   /// return view('welcome');
//});
Route::get('/pots', function () use ($posts) {
    return view('pots', ['pots' => $posts]);
});


