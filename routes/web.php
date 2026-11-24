<?php

use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\WebsiteBuilderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AI Builds My Website - Web Routes
|--------------------------------------------------------------------------
*/

// Home / Dashboard
Route::get('/', [WebsiteBuilderController::class, 'index'])->name('builder.index');

// Website Creation Flow
Route::prefix('builder')->name('builder.')->group(function () {
    Route::get('/create', [WebsiteBuilderController::class, 'create'])->name('create');
    Route::post('/store', [WebsiteBuilderController::class, 'store'])->name('store');
    Route::get('/{website}/edit', [WebsiteBuilderController::class, 'edit'])->name('edit');

    // Section Management
    Route::post('/section/{section}/update', [WebsiteBuilderController::class, 'updateSection'])->name('section.update');
    Route::post('/section/{section}/regenerate', [WebsiteBuilderController::class, 'regenerateSection'])->name('section.regenerate');
    Route::post('/section/{section}/toggle', [WebsiteBuilderController::class, 'toggleSectionVisibility'])->name('section.toggle');
    Route::post('/{website}/reorder', [WebsiteBuilderController::class, 'reorderSections'])->name('reorder');

    // Theme & Publishing
    Route::post('/{website}/theme', [WebsiteBuilderController::class, 'updateTheme'])->name('theme.update');
    Route::post('/{website}/publish', [WebsiteBuilderController::class, 'publish'])->name('publish');
    Route::post('/{website}/unpublish', [WebsiteBuilderController::class, 'unpublish'])->name('unpublish');

    // Edge Cases: Disambiguation & Conflicts
    Route::post('/business/{business}/resolve-conflict', [WebsiteBuilderController::class, 'resolveConflict'])->name('conflict.resolve');
    Route::post('/business/{business}/select-disambiguation', [WebsiteBuilderController::class, 'selectDisambiguation'])->name('disambiguation.select');
});

// Live Public Website & Inquiries
Route::get('/site/{slug}', [PublicSiteController::class, 'show'])->name('public.site');
Route::post('/site/{slug}/inquiry', [PublicSiteController::class, 'submitInquiry'])->name('public.inquiry');
