<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
public function add(Request $request, $id)
{
    $request->validate([
        'product_id' => 'required',
        'qty' => 'required|min:1',
    ]);

    $user_id = Auth::id();
    $cookie_id = $request->cookie('cart_cookie');

    if (!$cookie_id) {
        $cookie_id = uniqid('cart_', true);
        cookie()->queue(cookie('cart_cookie', $cookie_id, 60*24*30));
    }

    $cart = Cart::create([
        'user_id'   => $user_id,
        'cookie_id' => $user_id ? null : $cookie_id, 
        'product_id'=> $request->product_id,
        'qty'       => $request->qty,
        'status'    => 'Pending',
    ]);

    // ✅ Ab c aarts nikal lo
    $carts = Cart::with('product')
        ->when($user_id, function ($q) use ($user_id) {
            $q->where('user_id', $user_id);
        }, function ($q) use ($cookie_id) {
            $q->where('cookie_id', $cookie_id);
        })
        ->get();

    // ✅ Header render
    $headerHtml = view('cart.partials.header-cart', [
        'cartCount' => $carts->count(),
        'cartItems' => $carts
    ])->render();

    $mobileHtml = view('cart.partials.mobile-cart', [
        'cartCount' => $carts->count(),
        'cartItems' => $carts
    ])->render();



    if ($request->ajax()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Product added to cart',
            'cart_id' => $cart->id,
            'cart_count' => $carts->count(),
            'header_html' => $headerHtml,
            'mobile_html' => $mobileHtml,
        ]);
    }

    return redirect()->back();
}



  public function viewCart(Request $request)
{
    
    $user_id = Auth::id();
    $cookie_id = $request->cookie('cart_cookie');

    if ($user_id) {
        $carts = Cart::with(['product', 'product_image'])
            ->where(function ($q) use ($user_id, $cookie_id) {
                $q->where('user_id', $user_id);
                if ($cookie_id) {
                    $q->orWhere('cookie_id', $cookie_id);
                }
            })
            ->get();

        if ($cookie_id) {
            Cart::where('cookie_id', $cookie_id)->update([
                'user_id' => $user_id,
                'cookie_id' => null
            ]);
        }
    } else {
        $carts = Cart::with(['product', 'product_image'])
            ->where('cookie_id', $cookie_id)
            ->get();
    }
    // return  $carts;

    return view('cart', compact('carts'));
}

// public function removeCart(Request $request, $id)
// {
//     $cart = Cart::find($id);

//     if ($cart) {
//         if ((Auth::check() && $cart->user_id == Auth::id()) || 
//             (!$cart->user_id && $cart->cookie_id == $request->cookie('cart_cookie'))) {
//             $cart->delete();
//             return response()->json([
//                 'success' => true,
//                 'id' => $id,
//                 'message' => 'Item removed from cart'
//             ]);
//         }
//     }

//     return response()->json(['success' => false, 'message' => 'Item not found']);
// }

public function removeCart(Request $request, $id)
{
    $cart = Cart::find($id);

    if ($cart) {
        if ((Auth::check() && $cart->user_id == Auth::id()) || 
            (!$cart->user_id && $cart->cookie_id == $request->cookie('cart_cookie'))) {
            
            $cart->delete();

            // ---- Recalculate Subtotal ----
            $user_id = Auth::id();
            $cookie_id = $request->cookie('cart_cookie');

            $carts = Cart::with('product')
                ->when($user_id, function ($q) use ($user_id) {
                    $q->where('user_id', $user_id);
                }, function ($q) use ($cookie_id) {
                    $q->where('cookie_id', $cookie_id);
                })
                ->get();

            $subtotal = 0;
            foreach ($carts as $c) {
                $subtotal += $c->product->price * $c->qty;
            }

            // Coupon adjust
            $discount = session('discount', 0);
            $discountedTotal = max($subtotal - $discount, 0);

            // 🔹 Render order summary HTML partial
            $html = view('cart.partials.order-summary', [
                'carts' => $carts,
                'subtotal' => $subtotal
            ])->render();
                $headerHtml = view('cart.partials.header-cart', [
        'cartCount' => $carts->count(),
        'cartItems' => $carts
    ])->render();
      $mobileHtml = view('cart.partials.mobile-cart', [
        'cartCount' => $carts->count(),
        'cartItems' => $carts
    ])->render();

            return response()->json([
                'success' => true,
                'id' => $id,
                'message' => 'Item removed from cart',
                'subtotal' => number_format($subtotal, 2),
                'discount' => number_format($discount, 2),
                'total' => number_format($discountedTotal, 2),
                'cart_count' => $carts->count(),
                'html' => $html,
                'header_html' => $headerHtml,
                'mobile_html' => $mobileHtml
            ]);
        }
    }

    return response()->json(['success' => false, 'message' => 'Item not found']);
}



    public function applyCoupon(Request $request)
{
    $request->validate([
        'coupon_code' => 'required'
    ]);

    $coupon = Coupon::where('coupon_code', $request->coupon_code)
                    ->where('coupon_valid', '>=', now()) 
                    ->first();
    if (!$coupon) {
        return redirect()->back()->with('coupon_error', 'Invalid or expired coupon!');
    }

    if ($coupon->coupon_limit <= 0) {
        return redirect()->back()->with('coupon_error', 'Coupon usage limit reached!');
    } 

    // Calculate discount
    
    $subtotal = 0;
    $user_id = auth()->user()->id;
    $carts = Cart::with('product')->where('user_id', $user_id)->where('status', 'Pending')->get();
    // fetch carts
    // return  $carts; 

if ($carts->count() > 0) {
    foreach ($carts as $cart) {
        $subtotal += $cart->product->price * $cart->qty;
    }
} else {
    return redirect()->back()->with('coupon_error', 'Your cart is empty!');
}

$discountedTotal = $subtotal - $coupon->coupon_value;

    if ($discountedTotal < 0) {
        $discountedTotal = 0;
    }

    // Store in session
    session([
        'applied_coupon' => $coupon->coupon_code,
        'discount' => $coupon->coupon_value,
        'discounted_total' => $discountedTotal
    ]);

    return redirect()->back()->with('coupon_success', 'Coupon applied successfully!');
}


public function viewCookieCart(Request $request)
{
    $cookie_id = $request->cookie('cart_cookie');

    if (!$cookie_id) {
        return "No cookie cart found!";
    }

    $carts = Cart::with(['product', 'product_image'])
                ->where('cookie_id', $cookie_id)
                ->get();

    return $carts; // JSON ya dump ke liye
}


public function updateQty(Request $request)
{
    $request->validate([
        'cart_id' => 'required|exists:carts,id',
        'qty' => 'required|integer|min:1'
    ]);

    $cart = Cart::findOrFail($request->cart_id);
    $cart->qty = $request->qty;
    $cart->save();

    // Recalculate line total & subtotal
    $lineTotal = $cart->product->price * $cart->qty;
    $subtotal = Cart::where('cookie_id', $cart->cookie_id)
                    ->orWhere('user_id', $cart->user_id)
                    ->with('product')
                    ->get()
                    ->sum(function ($c) {
                        return $c->product->price * $c->qty;
                    });

    return response()->json([
        'success' => true,
        'lineTotal' => number_format($lineTotal, 2),
        'subtotal' => number_format($subtotal, 2)
    ]);
}


}
