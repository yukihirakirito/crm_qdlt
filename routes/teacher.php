<?php

use App\Http\Controllers\Admin\EducateController;
use App\Http\Controllers\Teacher\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::name('teacher.')->group(function() {
    Route::prefix('attendance')->name('attendance.')->group(function() {
        Route::get('{id}', [AttendanceController::class,'getGroup'])->name('get_group');
        Route::post('add', [AttendanceController::class,'createAttendance'])->name('add');
        Route::post('update', [AttendanceController::class,'updateAttendance'])->name('update');
    });
});
