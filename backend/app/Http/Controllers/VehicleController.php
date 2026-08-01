<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Loan;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['customer', 'loan'])
            ->latest()
            ->get();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $customers = Customer::orderBy('customer_name')->get();

        $loans = Loan::orderBy('loan_no')->get();

        $last = Vehicle::latest()->first();

        if ($last) {
            $number = intval(substr($last->vehicle_code, 2)) + 1;
        } else {
            $number = 1;
        }

        $vehicleCode = 'VE' . str_pad($number, 6, '0', STR_PAD_LEFT);

        return view('vehicles.create', compact(
            'vehicleCode',
            'customers',
            'loans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_code' => 'required|unique:vehicles',
            'customer_id' => 'required|exists:customers,id',
            'company' => 'required',
            'model' => 'required',
            'chassis_no' => 'required|unique:vehicles',
        ]);

        if ($request->hasFile('vehicle_photo')) {
            $validated['vehicle_photo'] = $request->file('vehicle_photo')
                ->store('vehicles', 'public');
        }

        if ($request->hasFile('rc_copy')) {
            $validated['rc_copy'] = $request->file('rc_copy')
                ->store('vehicles', 'public');
        }

        if ($request->hasFile('insurance_copy')) {
            $validated['insurance_copy'] = $request->file('insurance_copy')
                ->store('vehicles', 'public');
        }

        $validated['loan_id'] = $request->loan_id;
        $validated['variant'] = $request->variant;
        $validated['color'] = $request->color;
        $validated['engine_no'] = $request->engine_no;
        $validated['battery_no'] = $request->battery_no;
        $validated['registration_no'] = $request->registration_no;
        $validated['registration_date'] = $request->registration_date;
        $validated['insurance_company'] = $request->insurance_company;
        $validated['policy_no'] = $request->policy_no;
        $validated['insurance_expiry'] = $request->insurance_expiry;
        $validated['status'] = $request->status;
        $validated['remarks'] = $request->remarks;

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle saved successfully.');
    }
}