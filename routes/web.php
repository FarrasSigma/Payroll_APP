<?php

use App\Http\Controllers\auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthController::class, 'login'])->name('login');
Route::post('/action/login',[AuthController::class, 'actionLogin'])->name('action.login');
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');

// Routing admin
Route::middleware(['role:admin'])->group(function()  {

    Route::get('/admin', function () {
        return view('admin.index');
    });
    Route::get('/position', function () {
        return view('admin.position');
    }); 
    Route::get('/employee', function () {
        return view('admin.pegawai');
    }); 
    Route::get('/user',function(){
        return view('admin.pengguna');
    });
    Route::get('/payroll',function(){
        return view('admin.payroll');
    });
    Route::get('/attendance', function(){
        return view('admin.attendance');
    });

});
// END ROUTING ADMIN

// Routing user
Route::middleware(['role:user'])->group(function()  {

    Route::get('/user-attendance', function(){
        return view('user.kehadiran');
    });
    Route::get('/user-profile', function(){
        return view('user.profile');
    });
    Route::post('/user-profile', [AuthController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/payroll-user', function(){
        return view('user.payroll');
    });

});
// END ROUTING USER