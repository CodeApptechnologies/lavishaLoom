<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerAddress;
use App\Models\Order;

class CustomerAddressController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | List Addresses
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $addresses = $customer->addresses()->latest()->get();
        $orders = Order::where('customer_id', $customer->id)->latest()->get();

        return view('customer.dashboard', [
            'addresses' => $addresses,
            'orders' => $orders,
            'activeTab' => 'addresses'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Address Page
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('customer.address_create');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Address Page
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $customer = Auth::guard('customer')->user();
        $address = $customer->addresses()->findOrFail($id);

        return view('customer.address_create', compact('address'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store Address
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'phone' => 'required',
            'address_line1' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ]);

        $customer = Auth::guard('customer')->user();

        $isDefault = $request->has('is_default');

        if ($isDefault) {
            $customer->addresses()->update(['is_default' => false]);
        }

        $customer->addresses()->create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'country' => $request->country ?? 'India',
            'is_default' => $isDefault,
        ]);

        return redirect()->route('customer.addresses')
            ->with('success', 'Address Added Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Update Address
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required',
            'phone' => 'required',
            'address_line1' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ]);

        $customer = Auth::guard('customer')->user();
        $address = $customer->addresses()->findOrFail($id);

        $isDefault = $request->has('is_default');

        if ($isDefault) {
            $customer->addresses()->update(['is_default' => false]);
        }

        $address->update([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'country' => $request->country ?? 'India',
            'is_default' => $isDefault,
        ]);

        return redirect()->route('customer.addresses')
            ->with('success', 'Address Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Address
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $customer = Auth::guard('customer')->user();
        $address = $customer->addresses()->findOrFail($id);

        $address->delete();

        return back()->with('success', 'Address Deleted Successfully');
    }
}