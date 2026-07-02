<?php

use Illuminate\Support\Facades\Route;
use Modules\EmployeeManagement\app\Http\Controllers\EmployeeManagementController;

// Support both 'employees' and 'employeemanagements' with or without 'v1' prefix
Route::prefix('v1')->group(function () {
    Route::get('/employees/search', [EmployeeManagementController::class, 'search']);
    Route::apiResource('employees', EmployeeManagementController::class);
    
    Route::get('/employeemanagements/search', [EmployeeManagementController::class, 'search']);
    Route::apiResource('employeemanagements', EmployeeManagementController::class);
});

Route::get('/employees/search', [EmployeeManagementController::class, 'search']);
Route::apiResource('employees', EmployeeManagementController::class);

Route::get('/employeemanagements/search', [EmployeeManagementController::class, 'search']);
Route::apiResource('employeemanagements', EmployeeManagementController::class);
