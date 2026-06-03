<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ManagerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Employee Management
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    Route::get('employees/next-code', [EmployeeController::class, 'nextCode']);

    Route::apiResource('employees', EmployeeController::class);

    Route::get('departments', [DepartmentController::class, 'index']);

    Route::get('managers', [ManagerController::class, 'index']);

});