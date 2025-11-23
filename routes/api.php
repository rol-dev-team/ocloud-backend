<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailSendController;


#header('Access-Control-Allow-Origin: *');
#header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
#header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, Origin, Authorization');
#header('Access-Control-Allow-Credentials',' true');

// ->header('Access-Control-Allow-Origin', '*');
//       ->header('Access-Control-Allow-Methods', '*');
//       ->header('Access-Control-Allow-Headers',' Origin, Content-Type, Accept, Authorization, X-Request-With');
//       ->header('Access-Control-Allow-Credentials',' true');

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

Route::post('/emailsend', [EmailSendController::class, 'MailSend']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
