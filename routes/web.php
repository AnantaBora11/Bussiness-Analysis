<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

// Public Routes
// Public Routes (Accessible by anyone)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Guest Only Routes (Admins cannot access/submit)
Route::middleware('guest')->group(function () {
    Route::get('/analysis', [App\Http\Controllers\AnalysisController::class, 'index'])->name('analysis');

    Route::post('/analysis/result', [App\Http\Controllers\AnalysisController::class, 'showResult'])->name('analysis.result');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});

Route::get('/analysis/download-pdf', [App\Http\Controllers\AnalysisController::class, 'downloadPdf'])->name('analysis.download_pdf');

// Admin Auth Routes (Guest only)
Route::prefix('admin')->middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login']);
});

// Admin Protected Routes (Auth required)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/content', [ContentController::class, 'index'])->name('admin.content');
    Route::post('/content', [ContentController::class, 'update'])->name('admin.content.update');



    Route::get('/description', [App\Http\Controllers\AnalysisResultController::class, 'index'])->name('admin.description');
    Route::put('/description', [App\Http\Controllers\AnalysisResultController::class, 'update'])->name('admin.description.update');



    Route::get('/contact', [ContactController::class, 'index'])->name('admin.contact');
    Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('admin.contact.destroy');

    Route::get('/knowledge', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'index'])->name('admin.knowledge');
    
    // Symptoms
    Route::post('/knowledge/symptom', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'storeSymptom'])->name('admin.knowledge.symptom.store');
    Route::put('/knowledge/symptom/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'updateSymptom'])->name('admin.knowledge.symptom.update');
    Route::delete('/knowledge/symptom/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'destroySymptom'])->name('admin.knowledge.symptom.destroy');

    // Strategies
    Route::post('/knowledge/strategy', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'storeStrategy'])->name('admin.knowledge.strategy.store');
    Route::put('/knowledge/strategy/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'updateStrategy'])->name('admin.knowledge.strategy.update');
    Route::delete('/knowledge/strategy/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'destroyStrategy'])->name('admin.knowledge.strategy.destroy');

    // Rules
    Route::post('/knowledge/rule', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'storeRule'])->name('admin.knowledge.rule.store');
    Route::patch('/knowledge/rule/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'updateRule'])->name('admin.knowledge.rule.update');
    Route::delete('/knowledge/rule/{id}', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'destroyRule'])->name('admin.knowledge.rule.destroy');
});



