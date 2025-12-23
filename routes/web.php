<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\SettingController;
use Illuminate\Http\Request;

// Redirect root to notes index
Route::get('/', fn() => redirect()->route('notes.index'));

// Resourceful routes for notes
Route::resource('notes', NoteController::class);

// Custom toggle route
Route::patch('notes/{note}/toggle', [NoteController::class, 'toggle'])->name('notes.toggle');

Route::post('/notes/create', [NoteController::class, 'store'])->name('notes.store');

Route::delete('/attachments/{id}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

Route::get('attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');

Route::get('team', function (Request $request) {
    return view('team.index');
})->name('team.index');

// KEEP ONLY these for settings:
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');