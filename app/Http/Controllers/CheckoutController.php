<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CouponUsage;
use App\Models\Cart;
use App\Models\User;
use App\Models\Coupon;
use Stripe\Stripe;
use Illuminate\Support\Str;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Mail;    

class CheckoutController extends Controller
{
public function store(Request $request)
{
    $user = Auth::user();

    // Hamesha carts table se data lao
    $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('cart')->with('error', 'Your cart is empty!');
    }

    DB::beginTransaction();
    try {
        // Subtotal calculation directly from carts + products
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->qty;
        });

        $discount = 0;
        $couponCode = null;
        $coupon = null;

        if (session()->has('applied_coupon')) {
            $couponCode = session('applied_coupon');
            $discount = session('discount');
            $coupon = Coupon::where('coupon_code', $couponCode)->first();
        }

        $total = $subtotal - $discount;

        // Create Order
        $order = Order::create([
            'user_id'          => $user->id,
            'subtotal'         => $subtotal,
            'discount'         => $discount,
            'total'            => $total,
            'coupon_code'      => $couponCode,
            'status'           => 'Paid',
            'payment_intent_id'=> $request->input('payment_intent_id')
        ]);

        // Create Order Items (qty from carts, price from products)
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'qty'        => $item->qty,
                'price'      => $item->product->price
            ]);
        }

        // Track Coupon Usage
        if ($coupon) {
            CouponUsage::create([
                'coupon_id' => $coupon->id,
                'user_id'   => $user->id,
                'order_id'  => $order->id
            ]);
        }

        // Clear Cart
        Cart::where('user_id', $user->id)->delete();

        DB::commit();

        // Clear coupon session after success
        session()->forget(['applied_coupon', 'discount', 'discounted_total']);

        return response()->json([
            'success'  => true,
            'order_id' => $order->id,
            'message'  => '✅ Order placed successfully!'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => '❌ Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}

 
    public function createPaymentIntent(Request $request)
    {
        
        $user = Auth::user();
        if (!$user) {
          $request->validate([
            "first_name" => "required",          
            "email" => "required",  
            "phone_number" => "required"
          ]);

            $email = $request->input('email');
            $name = $request->input('first_name') ?? 'Guest User';
            $phone = $request->input('phone_number') ?? null;

            // Check if user exists by email
            $user = User::where('email', $email)->first();

            if ($user) {
                Auth::login($user);
            } else {
                // Create new guest user
                 $randomString = Str::random(8);


                $user = User::create([
                    'first_name' => $name,
                    'user_name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => Hash::make($randomString),
                ]);
                
                Auth::login($user);
                Mail::send('emails.welcome-temp-password', ['user' => $user, 'password' => $randomString], function ($message) use ($user) {
                  $message->to($user->email);
                  $message->subject('Welcome! Your Temporary Password');
                });
             
            }
            $cookie_id = $request->cookie('cart_cookie');
            if ($cookie_id) {
                Cart::where('cookie_id', $cookie_id)->update([
                    'user_id' => $user->id,
                    'cookie_id' => null
                ]);
            }
        }
           $carts = Cart::with('product')
                ->where('user_id', $user->id)
                ->get();

    if ($carts->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'Cart is empty'
        ], 400);
    }

    $subtotal = 0;
    foreach ($carts as $cart) {
        $subtotal += $cart->product->price * $cart->qty;
    }

    $total = session('discounted_total') ?? $subtotal;
    // dd( $total );

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => intval($total * 100),
                'currency' => $request->currency ?? 'usd',
                'metadata' => [
                      'first_name' => $user->first_name,
                'email'      => $user->email,
                'phone'      => $user->phone,
                'user_id'    => $user->id,
                ],
            ]);

            return response()->json([
                'success' => true,
                'clientSecret' => $paymentIntent->client_secret,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function success()
    {
        return view('stripe-success');
    }



}
