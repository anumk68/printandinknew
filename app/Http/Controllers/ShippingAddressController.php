<?php

namespace App\Http\Controllers;

use App\Models\ShippingAddressModel;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ShippingAddressController extends Controller
{
    public function shippingAddressAdd(Request $request)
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
            "postcode" => "required|integer"
        ]);
        $shipping_address = new ShippingAddressModel;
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
        if ($shipping_address->save()) {
            return redirect()->back()->with('success', 'Shipping address added successfully');
        } else {
            return redirect()->back()->with('error', 'Shipping address does not added');
        }
    }
  public function shippingAddressDelete()
{
    $user_id = Auth::id();
    $user = User::with('shipping')->find($user_id);

    if ($user && $user->shipping) {
        $user->shipping->delete();

        return redirect()->back()->with('success', 'Shipping address deleted successfully.');
    }

    return redirect()->back()->with('error', 'No shipping address found.');
}
}
