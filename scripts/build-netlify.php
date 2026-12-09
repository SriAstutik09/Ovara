<?php

/**
 * Pre-renders Laravel Blade pages (ID & EN) into `netlify-dist/` using the
 * exact model metadata from `netlify/functions/_data/model_pcos_weights.json`.
 *
 * Run locally whenever Blade views or `resources/lang/*` (e.g. biodata) change:
 *   php scripts/build-netlify.php
 */

declare(strict_types=1);

use App\Services\MlService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$weightsPath = __DIR__.'/../netlify/functions/_data/model_pcos_weights.json';
if (! file_exists($weightsPath)) {
    fwrite(STDERR, "Missing {$weightsPath}\n");
    exit(1);
}

$bundle = json_decode((string) file_get_contents($weightsPath), true);
$meta = $bundle['metadata'] ?? [];

$schema = [
    'available' => true,
    'tanggal_latih' => $meta['tanggal_latih'] ?? null,
    'model_final' => $meta['model_final'] ?? null,
    'set_fitur' => $meta['set_fitur'] ?? null,
    'feature_count' => count($meta['features'] ?? []),
    'dataset_rows' => $bundle['dataset_rows'] ?? 675,
    'features' => $meta['features'] ?? [],
    'mapping' => $meta['mapping'] ?? [],
    'input_numerik' => $meta['input_numerik'] ?? [],
    'bmi_dihitung_dari' => $meta['bmi_dihitung_dari'] ?? ['Weight_kg', 'Height_m'],
    'zona_risiko' => $meta['zona_risiko'] ?? [],
    'metrik_uji_80_20' => $meta['metrik_uji_80_20'] ?? [],
    'metrik_cv' => $meta['metrik_cv'] ?? [],
    'versi_library' => $meta['versi_library'] ?? [],
    'peringatan' => $meta['peringatan'] ?? '',
];

/** @var MlService $mlService */
$mlService = $app->make(MlService::class);

$distDir = __DIR__.'/../netlify-dist';
$pages = [
    ['locale' => 'id', 'uri' => '/', 'view' => 'pages.home', 'out' => "{$distDir}/index.html"],
    ['locale' => 'id', 'uri' => '/metodologi', 'view' => 'pages.methodology', 'out' => "{$distDir}/metodologi/index.html"],
    ['locale' => 'en', 'uri' => '/', 'view' => 'pages.home', 'out' => "{$distDir}/en/index.html"],
    ['locale' => 'en', 'uri' => '/metodologi', 'view' => 'pages.methodology', 'out' => "{$distDir}/en/metodologi/index.html"],
];

foreach ($pages as $p) {
    App::setLocale($p['locale']);

    $req = Request::create($p['uri'], 'GET');
    $route = Route::getRoutes()->match($req);
    $req->setRouteResolver(fn () => $route);
    $app->instance('request', $req);

    $formConfig = $mlService->buildFormConfig($schema);

    $html = view($p['view'], [
        'schema' => $schema,
        'formConfig' => $formConfig,
    ])->render();

    // Normalize all local APP_URL host prefixes to clean root-relative paths
    $html = str_replace(
        ['http://127.0.0.1:8000/', 'http://localhost:8000/', 'http://localhost/'],
        '/',
        $html
    );
    $html = str_replace(
        ['http://127.0.0.1:8000', 'http://localhost:8000', 'http://localhost'],
        '',
        $html
    );

    // Adjust internal page links on English static pages so navigation stays in English
    if ($p['locale'] === 'en') {
        $html = str_replace('href="/metodologi"', 'href="/en/metodologi/"', $html);
        $html = str_replace('href="/"', 'href="/en/"', $html);
        $html = str_replace('href=""', 'href="/en/"', $html);
        $html = str_replace('href="/#', 'href="/en/#', $html);
    } else {
        $html = str_replace('href="/metodologi"', 'href="/metodologi/"', $html);
        $html = str_replace('href=""', 'href="/"', $html);
    }

    $dir = dirname($p['out']);
    if (! is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    file_put_contents($p['out'], $html);
    echo "Rendered [{$p['locale']}] -> {$p['out']}\n";
}
