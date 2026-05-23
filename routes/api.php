<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TreeController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\ConfessionController;

// Health check
Route::get('health', fn() => response()->json([
    'status' => 'OK',
    'message' => 'Smart Tree QR Server is running',
    'timestamp' => now()->toISOString(),
]));

// Public auth
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/create-default-admin', [AuthController::class, 'createDefaultAdmin']);
Route::get('auth/verify', [AuthController::class, 'verify'])->middleware('jwt.auth');

// Public trees
Route::get('trees', [TreeController::class, 'index']);
Route::get('trees/{tree}', [TreeController::class, 'show']);

// QR endpoints
Route::post('qr/validate', [QrController::class, 'validateQr']);
Route::post('qr/scan', [QrController::class, 'scan']);
Route::post('trees/qr-scan', [QrController::class, 'scan']);

// Confession endpoints
Route::post('confession/register', [ConfessionController::class, 'store']);
Route::get('confession/check-access', [ConfessionController::class, 'checkAccess']);
Route::get('confession/proposal', [ConfessionController::class, 'getProposal']);
Route::post('confession/proposal/agreement', [ConfessionController::class, 'submitAgreement']);

// Admin endpoints (protected)
Route::middleware('jwt.auth')->prefix('admin')->group(function () {
    Route::post('trees', [AdminController::class, 'store']);
    Route::put('trees/{id}', [AdminController::class, 'update']);
    Route::delete('trees/{id}', [AdminController::class, 'destroy']);
    Route::post('import', [AdminController::class, 'import']);
    Route::post('generate-qr-codes', [AdminController::class, 'generateQRCodes']);
    Route::get('qr-codes/download', [AdminController::class, 'downloadQRCodes']);
    Route::get('import-logs', [AdminController::class, 'importLogs']);
    Route::get('find-duplicates', [AdminController::class, 'findDuplicates']);
    Route::post('delete-duplicates', [AdminController::class, 'deleteDuplicates']);
    
    // Notes management
    Route::get('notes', [NotesController::class, 'apiIndex']);
    Route::get('notes/{note}', [NotesController::class, 'show']);
    Route::post('notes', [NotesController::class, 'store']);
    Route::put('notes/{note}', [NotesController::class, 'update']);
    Route::delete('notes/{note}', [NotesController::class, 'destroy']);
});
