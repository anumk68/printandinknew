<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
   public function store(Request $request)
{
    $user_id = auth()->id();

    // Fetch carts
    $carts = Cart::with('product')
        ->where('user_id', $user_id)
        ->where('status', 'Pending')
        ->get();

    if ($carts->isEmpty()) {
        return redirect()->back()->with('error', 'Your cart is empty!');
    }

    // Subtotal calculate
    $subtotal = 0;
    foreach ($carts as $cart) {
        $subtotal += $cart->product->price * $cart->qty;
    }

    // Coupon & Discount
    $discount = session('discount') ?? 0;
    $coupon_code = session('applied_coupon') ?? null;
    $final_total = session('discounted_total') ?? $subtotal;

    // ✅ Order Create
    $order = Order::create([
        'user_id' => $user_id,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total' => $final_total,
        'coupon_code' => $coupon_code,
        'status' => 'Pending', // Or 'Processing'
    ]);

    // ✅ Order Items Insert
    foreach ($carts as $cart) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $cart->product_id,
            'qty' => $cart->qty,
            'price' => $cart->product->price,
        ]);
    }

    // ✅ Update Coupon Usage
    if ($coupon_code) {
        $coupon = Coupon::where('coupon_code', $coupon_code)->first();
        if ($coupon) {
            $coupon->decrement('coupon_limit');
        }
    }

    // ✅ Empty Cart or Update Status
    Cart::where('user_id', $user_id)->where('status', 'Pending')->delete();

    // ✅ Clear Coupon Session
    session()->forget(['applied_coupon', 'discount', 'discounted_total']);

    return redirect()->route('order.success')->with('success', 'Order placed successfully!');
}


public function adminShow($id)
{
    $order = Order::with(['items.product', 'user'])->findOrFail($id);

    return view('admin.orders.show', compact('order'));
}



public function updateStatus(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'status' => 'required|string'
    ]);

    $order = Order::find($request->order_id);
    $order->status = $request->status;
    $order->save();

    return response()->json(['success' => true]);
}

public function adminView(Request $request)
{
    $query = Order::with('items.product'); // Eager Loading for speed

    // Filter by Order ID
    if ($request->filled('order_id')) {
        $query->where('id', $request->order_id);
    }

    // Filter by Product Name
    if ($request->filled('product')) {
        $query->whereHas('items.product', function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->product . '%');
        });
    }

    // Filter by Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter by Date Range
    if ($request->filled('from_date') && $request->filled('to_date')) {
        $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
    }

    // Pagination
    $orders = $query->orderBy('id', 'desc')->paginate(10)->appends($request->query());

    return view('admin.orders.view', compact('orders'));
}




}
