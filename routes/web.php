<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tree;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\ConfessionController;

Route::get('/', function () {
    return view('home');
});

Route::get('/tree/{tree}', function (Tree $tree) {
    return view('tree', ['tree' => $tree]);
});

Route::get('/maps', function () {
    return view('maps');
});

Route::get('/admin', function () {
    return view('admin.login');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

// Notes Routes
Route::get('/elephant-gate', [NotesController::class, 'showPasswordPage'])->name('notes.password');
Route::post('/elephant-gate/verify', [NotesController::class, 'verifyPassword'])->name('notes.verify');
Route::get('/birthday-cake', [NotesController::class, 'showCake'])->name('notes.cake');
Route::get('/little-memories', [NotesController::class, 'index'])->name('notes.timeline');
Route::get('/note/{note}', [NotesController::class, 'showNote'])->name('note.show');
Route::post('/note/{note}/unlock', [NotesController::class, 'unlockNotePassword'])->name('note.unlock');
Route::post('/notes/unlock', [NotesController::class, 'unlockNote'])->name('notes.unlock');

// Confession Routes
Route::get('/confession', function () {
    return view('confession.index');
})->name('confession.index');

Route::get('/confession/home', function () {
    return view('confession.home');
})->name('confession.home');

Route::get('/confession/proposal', function () {
    return view('confession.proposal');
})->name('confession.proposal');
