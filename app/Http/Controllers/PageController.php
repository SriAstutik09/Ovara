<?php

namespace App\Http\Controllers;

use App\Services\MlService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(MlService $mlService): View
    {
        $schema = $mlService->getSchema();
        $formConfig = $mlService->buildFormConfig($schema);

        return view('pages.home', [
            'schema' => $schema,
            'formConfig' => $formConfig,
        ]);
    }

    public function methodology(MlService $mlService): View
    {
        $schema = $mlService->getSchema();
        $formConfig = $mlService->buildFormConfig($schema);

        return view('pages.methodology', [
            'schema' => $schema,
            'formConfig' => $formConfig,
        ]);
    }
}
