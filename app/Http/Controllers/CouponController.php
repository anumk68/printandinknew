<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function create(){
        return view('admin.coupons.create');        
    }
    public function store(Request $request){
        // return $request;
        $request->validate([
            'coupon_code' => 'required|min:8',
            'coupon_value' => 'required',
            'coupon_limit' => 'required',
            'coupon_valid' => 'required',
        ]);
        $coupon = Coupon::create([
            'coupon_code' => $request->coupon_code,
            'coupon_value' => $request->coupon_value,
            'coupon_limit' => $request->coupon_limit,
            'coupon_valid' => $request->coupon_valid,
        ]);      
            return redirect('/admin/coupon/view')->with('success', 'Coupon created successfully');
            
           }

           


public function view(Request $request)
{
    $query = Coupon::query();

    if ($request->filled('search')) {
        $query->where('coupon_code', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('status')) {
        if ($request->status === 'valid') {
            $query->where('coupon_valid', '>=', now());
        } elseif ($request->status === 'expired') {
            $query->where('coupon_valid', '<', now());
        }
    }

    $coupons = $query->orderBy('id', 'desc')->paginate(10);

    return view('admin.coupons.view', compact('coupons'));
}







           public function delete(Request $request, $id){
            $coupon = Coupon::find($id);
            if($coupon->delete()){
            return redirect('/admin/coupon/view')->with('success', 'Deleted successfully');
            }else{
            return redirect()->back()->with('error', 'Not deleted');
            }            
           }

           public function edit($id){
            $coupon = Coupon::find($id);
                return view('admin.coupons.edit', compact('coupon'));
           }
           public function update(Request $request, $id){

            $coupon = Coupon::find($id);

            $request->validate([
            'coupon_code' => 'required|min:8',
            'coupon_value' => 'required',
            'coupon_limit' => 'required',
            'coupon_valid' => 'required',
        ]);
            $coupon->coupon_code = $request->coupon_code;
            $coupon->coupon_value = $request->coupon_value;
            $coupon->coupon_limit = $request->coupon_limit;
            $coupon->coupon_valid = $request->coupon_valid;
              if($coupon->save()){
            return redirect('/admin/coupon/view')->with('success', 'Coupon updated successfully');
              }else{
            return redirect()->back()->with('error', 'Coupon not updated');
              }
           }
}
