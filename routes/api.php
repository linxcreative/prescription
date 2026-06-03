<?php

use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\Api\PrescriptionApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('prescription/masters/{type}', [PrescriptionApiController::class, 'masters']);
    Route::get('prescription/medicines/search', [PrescriptionApiController::class, 'searchMedicines']);
    Route::get('prescription/templates/{template}', [PrescriptionApiController::class, 'showTemplate']);
    Route::get('prescription/templates', [PrescriptionApiController::class, 'listTemplates']);
    Route::get('prescription/patients/{patient}', [PrescriptionApiController::class, 'getPatient']);
    Route::post('prescription/ai/suggest-medicines', [PrescriptionApiController::class, 'suggestMedicines']);
    Route::post('prescription/ai/suggest-diagnosis', [PrescriptionApiController::class, 'suggestDiagnosis']);
    Route::post('prescription/ai/create-template', [PrescriptionApiController::class, 'createTemplate']);
    Route::get('search-patients', [PatientApiController::class, 'search']);
});
