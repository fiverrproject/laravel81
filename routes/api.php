<?php

use App\Http\Controllers\ChatGptController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResumeBuilderController;
use Illuminate\Support\Facades\Route;

/*
| API routes (prefixed with /api automatically)
| Example: POST http://127.0.0.1:8002/api/resume/create
*/

Route::get('/', [HomeController::class, 'index']);

Route::middleware('resume.api.identity')->group(function () {
    Route::any('/resume/create', [ResumeBuilderController::class, 'createResume']);
    Route::any('/resume/createweb', [ResumeBuilderController::class, 'createResumeForWeb']);
    Route::any('/cv/create', [ResumeBuilderController::class, 'createCV']);
    Route::any('/festival/create', [ResumeBuilderController::class, 'festivalPost']);
    Route::any('/statusMaker/create', [ResumeBuilderController::class, 'statusMaker']);
    Route::any('/invitationCard/create', [ResumeBuilderController::class, 'invitationCard']);
});
