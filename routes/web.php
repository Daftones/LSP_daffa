<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SportfestController as C;
Route::get('/',[C::class,'home']);
Route::middleware('guest')->group(function(){
 Route::view('/register','auth',['mode'=>'register']); Route::post('/register',[C::class,'register'])->middleware('throttle:6,1');
 Route::view('/status','auth',['mode'=>'status']); Route::post('/status',[C::class,'status'])->middleware('throttle:6,1');
 Route::view('/login','auth',['mode'=>'login'])->name('login'); Route::post('/login',[C::class,'login'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[C::class,'dashboard'])->name('dashboard'); Route::post('/logout',[C::class,'logout']);
 Route::post('/sports/{sport}/register',[C::class,'enroll']); Route::post('/registrations/{registration}/pay',[C::class,'pay']);
 Route::post('/admin/users/{user}',[C::class,'verifyUser']); Route::post('/admin/registrations/{registration}',[C::class,'verifyRegistration']); Route::post('/admin/payments/{payment}',[C::class,'verifyPayment']); Route::get('/admin/payments/{payment}/proof',[C::class,'proof']);
 Route::post('/admin/announcements',[C::class,'announcement']); Route::put('/admin/announcements/{announcement}',[C::class,'announcement']); Route::delete('/admin/announcements/{announcement}',[C::class,'deleteAnnouncement']); Route::get('/admin/health',[C::class,'health']);
});
