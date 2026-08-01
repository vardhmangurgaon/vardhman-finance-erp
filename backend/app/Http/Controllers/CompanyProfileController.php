<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $company = CompanyProfile::first();

        return view('company.index', compact('company'));
    }

    public function store(Request $request)
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => $request->company_name,
                'address'      => $request->address,
                'gst_number'   => $request->gst_number,
                'phone'        => $request->phone,
                'email'        => $request->email,
            ]
        );

        return redirect('/')->with('success', 'Company information saved successfully.');
    }
}
