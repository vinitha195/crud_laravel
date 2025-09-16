<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\crud;
use App\Http\Controllers\Crud1;

//CRUD Query Builder
// Route::get('/',[crud::class,'index']);
// Route::post('/insertdata',[crud::class,'create']);
// Route::get('/editdata/{id}',[crud::class,'edit_contact']);
// Route::get('/deletedata/{id}',[crud::class,'delete_contact']);
// Route::post('/updatedata/{id}',[crud::class,'updatedata']);


//CRUD1 using ORM
Route::get('/',[crud1::class,'index']);
Route::post('/insertdata',[Crud1::class,'create']);
Route::get('/deletedata/{id}',[Crud1::class,'delete_contact']);
Route::get('/editdata/{id}',[Crud1::class,'edit_contact']);
Route::post('/updatedata/{id}',[Crud1::class,'updatedata']);
?>
