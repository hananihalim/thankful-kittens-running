<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/customer/{id}/unread', [AnnouncementController::class, 'unread']);
Route::get('/mark-read', [AnnouncementController::class, 'showForm']);
Route::post('/mark-read', [AnnouncementController::class, 'markAsRead']);
