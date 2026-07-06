<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\GeminiSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ActivityDetailController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AiAssistantController;

Route::get('/', function () { return redirect('/home'); });

// ROUTE GUEST
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('auth.login'); })->name('login');
    Route::get('/register', function () { return view('auth.register'); });
    Route::get('/forgot-password', function () { return view('auth.forgot'); });
    
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']); 
    Route::get('/evaluation', [EvaluationController::class, 'index']);
});

// ROUTE AUTH
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index']); 
    
    Route::get('/evaluation', [App\Http\Controllers\EvaluationController::class, 'index']);
    
    // SOLUSI PALING BENAR: Mengalihkan akses tanpa ID langsung kembali ke /home
    // Ini mencegah 404 Not Found dan Undefined Variable tanpa merusak struktur lainnya
    Route::get('/activity-detail', function () { return redirect('/home'); });
    Route::delete('/projects/{id}', [ActivityDetailController::class, 'destroy'])->name('projects.destroy');
    
    Route::get('/setting', function () { return view('setting'); });
    Route::get('/ai-assistant', function () { return view('ai-assistant'); });
    Route::get('/project-targets', function () { return view('project-targets'); });
    
    // RUTE UTAMA DETAIL (Menggunakan ID)
    Route::get('/activity-detail/{id}', [ActivityDetailController::class, 'show']);
    Route::post('/tasks/update-status', [App\Http\Controllers\TaskController::class, 'update'])->name('tasks.update-status');
    // Tambahkan baris ini ke dalam routes/web.php di dalam grup middleware('auth')
    Route::post('/tasks/toggle/{id}', [App\Http\Controllers\TaskController::class, 'toggle'])->name('tasks.toggle');

    // Handle aksi form setting
    Route::post('/setting/profile', [SettingController::class, 'updateProfile']);
    Route::post('/setting/password', [SettingController::class, 'updatePassword']);
    Route::post('/setting/gemini-api', [GeminiSettingController::class, 'updateApiKey']);

    // ROUTE UNTUK INTEGRASI AI
    Route::post('/ai-assistant/create', [AiAssistantController::class, 'create'])->name('ai-assistant.create');
    Route::post('/ai-assistant/chat', [App\Http\Controllers\AiAssistantController::class, 'chat']);
    Route::post('/evaluation/generate-ai', [App\Http\Controllers\EvaluationController::class, 'generateAi'])->name('evaluation.generate-ai');
    Route::post('/ai/chat', [AiAssistantController::class, 'chat']);
   
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});