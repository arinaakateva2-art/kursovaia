<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Application; 

// ==========================================
// 1. ПУБЛИЧНЫЕ МАРШРУТЫ (Доступны всем)
// ==========================================
Route::get('/', [PostController::class, 'index'])->name('posts.index');


// ==========================================
// 2. ЛИЧНЫЙ КАБИНЕТ И ПРОФИЛЬ (Только для авторизованных)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    // ОБНОВЛЕНО: Теперь передаем заявку в dashboard
    Route::get('/dashboard', function () {
        $myApplication = Application::where('email', auth()->user()->email)->latest()->first();
        return view('dashboard', compact('myApplication'));
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    // Профиль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Создание и редактирование постов (Авторы)
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});


// ==========================================
// 3. МОДЕРАЦИЯ (Менеджеры и Админы)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/moderation', [PostController::class, 'moderation'])->name('moderation.index');
    Route::post('/posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
    Route::post('/posts/{post}/reject', [PostController::class, 'reject'])->name('posts.reject');
});


// ==========================================
// 4. АДМИН-ПАНЕЛЬ (Только для роли admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Главная страница админки
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Смена роли пользователя
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    
    // Блокировка/разблокировка
    Route::patch('/users/{user}/block', [AdminController::class, 'toggleBlock'])->name('admin.users.block');
});

Route::get('/my-posts', [PostController::class, 'myPosts'])->name('posts.my');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');

// Группа для админских маршрутов (используем role:admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/applications', [ApplicationController::class, 'index'])->name('admin.applications');
    Route::patch('/admin/applications/{application}/update', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
});

// ==========================================
// 5. АВТОРИЗАЦИЯ (Laravel Breeze/Jetstream)
// ==========================================
require __DIR__.'/auth.php';