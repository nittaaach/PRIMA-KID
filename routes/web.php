<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\GrowthController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\EducationalContentController;
use App\Http\Controllers\KaderParentController;
use App\Http\Controllers\AlertController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (requires authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard (role-based redirect)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Child management
    Route::resource('children', ChildController::class);

    // Growth records
    Route::get('/children/{child}/growth', [GrowthController::class, 'index'])->name('growth.index');
    Route::post('/children/{child}/growth', [GrowthController::class, 'store'])->name('growth.store');

    // Educational content (public read)
    Route::get('/educational-content', [EducationalContentController::class, 'index'])->name('educational.index');
    Route::get('/educational-content/{slug}', [EducationalContentController::class, 'show'])->name('educational.show');

    // Meal plans
    Route::get('/meal-plans', [MealPlanController::class, 'index'])->name('meals.index');
    Route::get('/meal-plans/{mealPlan}', [MealPlanController::class, 'show'])->name('meals.show');
});

// Kader-only routes
Route::middleware(['auth'])->prefix('kader')->name('kader.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kaderDashboard'])->name('dashboard');
    Route::get('/children', [ChildController::class, 'kaderIndex'])->name('children.index');
    
    // Parent Account Management
    Route::get('/parents/create', [KaderParentController::class, 'create'])->name('parents.create');
    Route::post('/parents', [KaderParentController::class, 'store'])->name('parents.store');
    
    // Alerts
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
});

// Parent-only routes
Route::middleware(['auth'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'parentDashboard'])->name('dashboard');
    Route::get('/children', [ChildController::class, 'parentIndex'])->name('children.index');
});
