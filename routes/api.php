<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post("/login", [\App\Http\Controllers\AuthController::class, "login"] );
Route::post("/register", [\App\Http\Controllers\AuthController::class, "register"] );

Route::middleware('auth:sanctum')->group(function (){
    Route::post("/logout", [\App\Http\Controllers\AuthController::class, "register"] );
    Route::get("/user",[\App\Http\Controllers\AuthController::class,"get_user"]);
    Route::get("/courses",[\App\Http\Controllers\CourseController::class,"courses"]);
    Route::post("/append_course",[\App\Http\Controllers\CourseController::class,"append_course"]);
    Route::get("/get_course/{id}",[\App\Http\Controllers\CourseController::class,"get_course"]);
    Route::post("/course_create",[\App\Http\Controllers\CourseController::class,"course_create"])->middleware("isAdmin");
    Route::post("/comment/leave",[\App\Http\Controllers\CommentController::class,"comment_leave"]);
});
