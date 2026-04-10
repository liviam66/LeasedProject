<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersdataController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
    
});



Route::resource('usersdata', UsersdataController::class);

Route::get('http://localhost:8000/api/usersdata', 'UsersdataController@index');
// routes/api.php

Route::put('http://localhost:8000/api/usersdata/{id}', 'UsersdataController@update');



