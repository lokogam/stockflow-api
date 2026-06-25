<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/docs/openapi.yaml', function () {
    $yamlPath = base_path('app/sion/openapi.yaml');
    $yaml = file_get_contents($yamlPath);

    if ($yaml === false) {
        abort(500, 'No fue posible cargar la especificacion OpenAPI.');
    }

    $appUrl = (string) config('app.url');

    $yaml = str_replace(
        '__APP_URL__',
        $appUrl,
        $yaml
    );

    return response($yaml, 200, [
        'Content-Type' => 'text/yaml; charset=UTF-8',
    ]);
})->name('docs.openapi');

Route::get('/docs', function () {
    return view('docs.index', [
        'openapiUrl' => route('docs.openapi', [], false),
    ]);
})->name('docs.index');

require __DIR__.'/auth.php';
