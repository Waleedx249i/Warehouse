<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoucherController;

Route::post('/vouchers/save', [VoucherController::class, 'apiStore']);
