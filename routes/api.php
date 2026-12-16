<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::get('/user',fn(Request $r)=>$r->user()->only(['id','name','email']))->middleware('auth:sanctum');
