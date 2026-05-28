<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('Login_Reg.login');
});

Route::view('/registration','Login_Reg.registration');
Route::view('/forget','Login_Reg.forget');


// ========================Registration===========================
Route::post('/storegerdata',[AuthController::class,'storeRegisterData']);

// ================= LOGIN =================
Route::post('/login',[AuthController::class,'Login']);

// ==================Logout================
Route::get('/logout', function () {
    session()->flush();   // remove all session
    return redirect('/'); // back to login page
});


// ================= PROTECTED ROUTES =================
Route::middleware('authgroup')->group(function () {

    Route::view('/lay','layouts.lay');

    // Create Resume Pages
    Route::view('/basic-details','resume.basic');
    Route::view('/education','resume.education');
    Route::view('/skill','resume.skill');

    // Edit Page
    Route::view('/edit','resume.edit');

});