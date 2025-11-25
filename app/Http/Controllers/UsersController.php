<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendPasswordMail;

class UsersController extends Controller
{
    public function index()
    {
        return view('user-sign-page');
    }
   public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:users,email'
    ]);

    $randomString = Str::random(8);

    $user = new User;
    $user->user_name = strstr($request->email, '@', true);
    $user->email = $request->email;
    $user->password = Hash::make($randomString);
    $user->is_first = 1;

    
    if ($user->save()) {
    Mail::to($request->email)->send(new SendPasswordMail($randomString, $user->user_name));

    return redirect('/login')->with('success', 'User registered and password sent to email.');
} else {
    return redirect()->back()->with('error', 'User registration failed.');
}

}

    public function signIn(Request $req)
    {
      
        $req->validate([
            'user_name_email' => 'required',
            "password" => 'required',
        ]);

        $credential = [
            filter_var($req->user_name_email, FILTER_VALIDATE_EMAIL) ? 'email' : 'user_name' => $req->user_name_email,
            'password' => $req->password,
        ];
        if (Auth::attempt($credential, $req->remember)) {
            $req->session()->regenerate();           
            $cookie_id = $req->cookie('cart_cookie');
            if($cookie_id){
            Cart::where('cookie_id', $cookie_id)->delete();
            }

            return redirect('/my-account/dashboard');
        } else {

            return back()->withErrors(['user_name_email' => 'Invalid username or password'])->withInput();
        }
    }
    public function signOut(Request $request)
    {  
            $user_id = Auth::id();      
            if($user_id){
            Cart::where('user_id', $user_id)->delete();
            }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

public function userDashboard(){   
    $user_details = Auth::user();
     $user_billing = Auth::user()->load('billing');
    $user_shipping = Auth::user()->load('shipping');
    return view('user-dash', compact(['user_details', 'user_billing', 'user_shipping']));
   
}
public function userOrders(){
     $user_details = Auth::user();
     $orders = Order::with(['items.product'])
        ->where('user_id', $user_details->id)
        ->orderBy('created_at', 'desc')
        ->get();
    return view('orders', compact('user_details', 'orders'));   
}



public function userDownloads(){
     $user_details = Auth::user();
    return view('downloads', compact('user_details')); 
}
public function editAddress(){
     $user_details = Auth::user();
    return view('edit-address', compact('user_details')); 
}
public function userBilling(){
      $user_details = Auth::user()->load('billing');
    return view('billing', compact('user_details')); 
}
public function userShipping(){    
      $user_details = Auth::user()->load('shipping');
    //   return $user_details;
    return view('shipping', compact('user_details')); 
}

public function userWishlist()
{
    $user_details = Auth::user();      
    $auth_id = Auth::id();
    $wishlists = Wishlist::with(['user', 'product'])
        ->where('user_id', $auth_id)
        ->get();

    foreach ($wishlists as $wishlist) {
        $wishlist->product->cart_added = Cart::where('user_id', $auth_id)
            ->where('product_id', $wishlist->product_id)
            ->exists();
    }
  
    return view('dash-wishlist', compact(['user_details', 'wishlists'])); 
}



    public function editAccount()
    {
        $user_id = Auth::id();
        $user_details = User::where('id', $user_id)->first();
        return view('edit-account', compact('user_details'));
    }

   public function updateBasic(Request $request, $id)
{
    $request->validate([
        "first_name" => "required",
        "last_name" => "required",
        "user_name" => "required",
    ]);

    $user_id = Auth::id(); 
    $user_details = User::findOrFail($user_id);

    $user_details->first_name = $request->first_name;
    $user_details->last_name = $request->last_name;
    $user_details->user_name = $request->user_name;

    if ($user_details->save()) {
        return response()->json(['success' => true, 'message' => 'Account details updated successfully!']);
    } else {
        return response()->json(['success' => false, 'message' => 'Failed to update account details.']);
    }
}

  public function updatePass(Request $request, $id)
{
    $request->validate([
        "current_password" => "required",
        "new_password" => "nullable|min:8|confirmed",
    ]);

    $user = Auth::user();

    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json(['status' => 'error', 'message' => 'Current password does not match'], 400);
    }

    if ($request->filled('new_password')) {
        $user->password = bcrypt($request->new_password);
    }

    if ($user->save()) {
        return response()->json(['status' => 'success', 'message' => 'Password updated successfully']);
    } else {
        return response()->json(['status' => 'error', 'message' => 'Failed to update password'], 500);
    }
}

    public function uploadProfile(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:png,jpg,webp,jpeg|max:1080',
        ]);
        $user_id = Auth::id();
        $user_details = User::where('id', $user_id)->first();
        
        $image = $request->file('profile_picture');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads'), $imageName);

        $user_details->profile_picture =  $imageName;




        if ($user_details->save()) {
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'Profile does not updated');
        }
    }

   


  public function forget(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email'
    ]);

    $user = User::where('email', $request->email)->first();
    $newPassword = Str::random(8);

    $user->password = Hash::make($newPassword);
    $user->is_first = 1;
    $user->save();

    Mail::to($user->email)->send(new SendPasswordMail($newPassword, $user->user_name, 'reset'));

    return redirect('/login')->with('success', 'A new password has been sent to your email.');
}


public function allUsers(Request $request)
{
   $allusers = User::paginate(10); 
   return view('admin.users.view', compact('allusers'));
}

}
