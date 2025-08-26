<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
    // dd(DB::table('REGONLINE.SATUSEHAT_FASE1')->first());
});
