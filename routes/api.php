<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TodoController;

// Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/signup', [AuthController::class, 'signup']);

// Users
Route::prefix('users')->group(function () {
    Route::post('/', [UserController::class, 'createUser']);
    Route::get('/', [UserController::class, 'getUsers']);
    Route::get('/{id}', [UserController::class, 'getUserById']);
    Route::put('/{id}', [UserController::class, 'updateUser']);
    Route::delete('/{id}', [UserController::class, 'deleteUser']);
});

// Todos
Route::prefix('todos')->group(function () {
    Route::get('/', [TodoController::class, 'getTodos']); // <--- Added this
    Route::post('/', [TodoController::class, 'createTodo']);
    Route::get('/{email}', [TodoController::class, 'getTodosByUser']);
    Route::delete('/{id}', [TodoController::class, 'deleteTodo']);
    Route::put('/{id}', [TodoController::class, 'toggleTodo']);
});
