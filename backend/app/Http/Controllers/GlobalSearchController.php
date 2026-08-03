<?php

namespace App\Http\Controllers;

use App\Http\Controllers\GlobalSearchController;

Route::get('/search',
    [GlobalSearchController::class,'index'])
    ->name('search');

use Illuminate\Http\Request;
use App\Services\GlobalSearchService;

class GlobalSearchController extends Controller
{
    protected GlobalSearchService $service;

    public function __construct(GlobalSearchService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $search = trim($request->get('search'));

        $result = [];

        if (!empty($search)) {

            $result = $this->service->search($search);

        }

        return view(
            'search.index',
            compact(
                'search',
                'result'
            )
        );
    }
}