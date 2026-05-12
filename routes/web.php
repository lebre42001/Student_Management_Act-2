<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to student list
Route::get('/', function () {
    return redirect()->route('students.index');
});

// Student resource routes
// GET    /students           -> index   (list all)
// GET    /students/create    -> create  (show form)
// POST   /students           -> store   (save new)
// GET    /students/{id}      -> show    (view one)
// GET    /students/{id}/edit -> edit    (show edit form)
// PUT    /students/{id}      -> update  (save edits)
// DELETE /students/{id}      -> destroy (delete)
Route::resource('students', StudentController::class);
