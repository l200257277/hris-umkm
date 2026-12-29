<?php

use App\Http\Controllers\Api\LeaveTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/jenis-cuti', [LeaveTypeController::class, 'index']);