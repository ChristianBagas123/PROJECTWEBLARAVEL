<?php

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

    Route::get('/', 'RecipeController@home');
    Route::get('/searchguest', 'RecipeController@actsearchguest');
    Route::get('/login', 'RecipeController@login')->name('login');
    Route::post('/ceklogin', 'RecipeController@ceklogin');
    Route::get('/recipe', 'RecipeController@recipe');
    Route::get('/recipe/form-recipe', 'RecipeController@addrecipe');
    Route::post('/save', 'RecipeController@saverecipe');
    Route::get('/recipe/form-ubah/{id}', 'RecipeController@editrecipe');
    Route::put('/update/{id}', 'RecipeController@updaterecipe');
    Route::get('/delete/{id}', 'RecipeController@deleterecipe');
    Route::get('/searchadmin', 'RecipeController@actsearchadmin');
    Route::get('/logout', 'RecipeController@logout');
    Route::get('/ubahpass', 'RecipeController@ubahpass');
    Route::post('/updatepass', 'RecipeController@updatepass');
    Route::get('/dtlresepadmin/{id}', 'RecipeController@dtlresepadmin');
    Route::get('/dtlresepguest/{id}', 'RecipeController@dtlresepguest');
    Route::get('/login/form-regis', 'RecipeController@adduser');
    Route::post('/saveuser', 'RecipeController@saveuser');




