<?php

namespace App\Http\Controllers;

use App\Models\BillingAddressModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingAddressController extends Controller
{
    public function billingAddressAdd(Request $request)
    {
        $request->validate([
            "first_name" => "required|string",
            "last_name" => "required|string",
            // "company_name" => "required",
            "country" => "required",
            "address_main" => "required",
            // "address_opt" => ,
            "town" => "required|string",
            // "county" => "required|string",
            "postcode" => "required|integer",
            "phone"=>"required|integer",
            "email"=>"required"
        ]);
        $shipping_address = new BillingAddressModel;
        $shipping_address->user_id = Auth::id();
        $shipping_address->first_name = $request->first_name;
        $shipping_address->last_name = $request->last_name;
        $shipping_address->company_name = $request->company_name;
        $shipping_address->country = $request->country;
        $shipping_address->address_main = $request->address_main;
        $shipping_address->address_opt = $request->address_opt;
        $shipping_address->town = $request->town;
        $shipping_address->county = $request->county;
        $shipping_address->postcode = $request->postcode;
        $shipping_address->phone = $request->phone;
        $shipping_address->email = $request->email;
        if ($shipping_address->save()) {
            return redirect()->back()->with('success', 'Billing address added successfully');
        } else {
            return redirect()->back()->with('error', 'Billing address does not added');
        }
    }
      public function billingAddressDelete()
{
    $user_id = Auth::id();
    $user = User::with('billing')->find($user_id);

    if ($user && $user->billing) {
        $user->billing->delete();

        return redirect()->back()->with('success', 'Billing address deleted successfully.');
    }

    return redirect()->back()->with('error', 'No Billing address found.');
}
}
