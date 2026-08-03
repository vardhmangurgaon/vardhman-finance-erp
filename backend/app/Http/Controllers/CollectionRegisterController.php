<?php

namespace App\Http\Controllers;

use App\Services\CollectionRegisterService;
use Illuminate\Http\Request;

class CollectionRegisterController extends Controller
{
    /**
     * Collection Register Service
     */
    protected CollectionRegisterService $service;

    /**
     * Constructor
     */
    public function __construct(CollectionRegisterService $service)
    {
        $this->service = $service;
    }

    /**
     * Collection Register
     */
    public function index(Request $request)
    {
        $collections = $this->service->search($request);

        return view(
            'collection-register.index',
            compact('collections')
        );
    }
}