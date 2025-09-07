<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController; // Optional, for admin endpoints
use Illuminate\Http\Request;
use App\Http\Controllers\CourseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public routes
Route::post('/users', [AuthController::class, 'register']); // Register
Route::post('/login', [AuthController::class, 'login']);    // Login
Route::post('/courses', [CourseController::class, 'store'])->middleware('auth:sanctum');

// Route to get all courses for a specific instructor.
Route::get('/instructors/{user_id}/courses', [CourseController::class, 'getInstructorCourses']);


// Protected routes (require Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); // Logout

    // Admin-only routes example
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);              // Get all users
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole']); // Update user role
    });
});
// A sample route to verify Sanctum authentication
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
