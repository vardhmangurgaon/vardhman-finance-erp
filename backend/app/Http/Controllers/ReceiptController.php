<?php

namespace App\Http\Controllers;

use App\Models\Collection;

class ReceiptController extends Controller
{
    public function index()
    {
        $collections = Collection::with([
            'loan.customer',
            'emi'
        ])->latest()->get();

        return view('receipts.index', compact('collections'));
    }

    public function show($id)
    {
        $collection = Collection::with([
            'loan.customer',
            'emi'
        ])->findOrFail($id);

        return view('receipts.show', compact('collection'));
    }
}