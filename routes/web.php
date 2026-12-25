<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerThesisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GroupProjectController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    // Dashboard & Logout
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Academic Management
    Route::get('/academic', [AcademicController::class, 'index'])->name('academic.index');
    Route::post('/academic/semesters', [AcademicController::class, 'storeSemester'])->name('academic.semesters.store');
    Route::patch('/academic/semesters/{semester}/activate', [AcademicController::class, 'activateSemester'])->name('academic.semesters.activate');
    Route::patch('/academic/semesters/{semester}', [AcademicController::class, 'updateSemester'])->name('academic.semesters.update');
    
    Route::post('/academic/semesters/{semester}/courses', [AcademicController::class, 'storeCourse'])->name('academic.courses.store');
    Route::patch('/academic/courses/{course}/grade', [AcademicController::class, 'updateCourseGrade'])->name('academic.courses.grade');
    Route::delete('/academic/courses/{course}', [AcademicController::class, 'destroyCourse'])->name('academic.courses.destroy');

    Route::post('/academic/courses/{course}/tasks', [AcademicController::class, 'storeTask'])->name('academic.tasks.store');
    Route::patch('/academic/tasks/{task}/status', [AcademicController::class, 'updateTaskStatus'])->name('academic.tasks.status');
    Route::delete('/academic/tasks/{task}', [AcademicController::class, 'destroyTask'])->name('academic.tasks.destroy');

    // Personal Finance Tracker
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/finance/transactions', [FinanceController::class, 'storeTransaction'])->name('finance.transactions.store');
    Route::delete('/finance/transactions/{transaction}', [FinanceController::class, 'destroyTransaction'])->name('finance.transactions.destroy');
    Route::post('/finance/budget', [FinanceController::class, 'upsertBudget'])->name('finance.budget.upsert');

    // Academic Document Organizer
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Group Project Management
    Route::get('/projects', [GroupProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [GroupProjectController::class, 'store'])->name('projects.store');
    Route::post('/projects/{project}/members', [GroupProjectController::class, 'addMember'])->name('projects.members.store');
    Route::post('/projects/{project}/tasks', [GroupProjectController::class, 'storeTask'])->name('projects.tasks.store');
    Route::patch('/projects/tasks/{task}/status', [GroupProjectController::class, 'updateTaskStatus'])->name('projects.tasks.status');
    Route::post('/projects/{project}/notes', [GroupProjectController::class, 'storeNote'])->name('projects.notes.store');

    // Internship, Career & Final Project
    Route::get('/growth', [CareerThesisController::class, 'index'])->name('growth.index');
    Route::post('/growth/internships', [CareerThesisController::class, 'storeInternship'])->name('growth.internships.store');
    Route::patch('/growth/internships/{internship}/status', [CareerThesisController::class, 'updateInternshipStatus'])->name('growth.internships.status');
    Route::post('/growth/careers', [CareerThesisController::class, 'storeCareerGoal'])->name('growth.careers.store');
    Route::post('/growth/final-projects', [CareerThesisController::class, 'storeFinalProject'])->name('growth.final-projects.store');
    Route::patch('/growth/final-projects/{finalProject}', [CareerThesisController::class, 'updateFinalProject'])->name('growth.final-projects.update');

    // Freemium / Billing
    Route::get('/billing', [SubscriptionController::class, 'index'])->name('billing.index');
    Route::post('/billing/upgrade', [SubscriptionController::class, 'upgrade'])->name('billing.upgrade');
    Route::post('/billing/downgrade', [SubscriptionController::class, 'downgrade'])->name('billing.downgrade');

    // Admin Panel
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    });
});
