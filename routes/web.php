<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/docs/openapi.yaml', function () {
    return response()->file(base_path('app/sion/openapi.yaml'), [
        'Content-Type' => 'text/yaml; charset=UTF-8',
    ]);
})->name('docs.openapi');

Route::get('/docs', function () {
    return view('docs.index', [
        'openapiUrl' => route('docs.openapi', [], false),
    ]);
})->name('docs.index');

require __DIR__.'/auth.php';
