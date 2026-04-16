<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Chuyển hướng trang chủ vào trang danh sách Task
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::resource('tasks', TaskController::class)->except(['create', 'show']);
