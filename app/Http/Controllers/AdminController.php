<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use App\Models\Blog;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }
    public function storeLogin(Request $request){
        $admin = new Admin;
        $admin->username = $request->username;
        $admin->password = Hash::make($request->password);  
        if($admin->save()){
            echo "success";
        }else{
            echo "declined";
        }
    }
   public function access(Request $req)
{
    $req->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $loginType = filter_var($req->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (Auth::guard('admin')->attempt([$loginType => $req->username, 'password' => $req->password])) {
        $req->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }

    return back()->withErrors(['username' => 'Invalid credentials'])->withInput();
}

    public function logout(Request $req)
    {
        Auth::guard('admin')->logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect('/admin/login');
    }
    public function dashboard(){
        $orders = Order::with(['items.product'])->count();
        $allusers = User::all()->count();
        $blogs = Blog::all()->count();
        $contacts = Contact::all()->count();
        $recentBlogs = Blog::orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();
                 

        return view('admin.dashboard', compact(['orders', 'allusers', 'blogs', 'contacts', 'recentBlogs']));
    }




      public function showForgotForm()
    {
        return view('admin.auth.forgot');
    }

    public function sendForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->with('error', 'Email not found!');
        }

        // Generate temporary password
        $tempPassword = Str::random(8);

        // Update admin password
        $admin->password = Hash::make($tempPassword);
        $admin->is_temp_password = true;
        $admin->save();

        // Send email
        Mail::raw("Your new temporary password is: $tempPassword", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Your New Admin Password');
        });

        return back()->with('success', 'A new password has been sent to your email.');
    }

    // public function newPassword(){

    // }
    
}


