<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Product;

class WishlistController extends Controller
{
    //
// public function add(Request $request, $id)
// {
//     if (!Auth::check()) {
//         return response()->json(['success' => false, 'redirect' => url('/login'), 'message' => 'Login required'], 401);
//     }

//     Wishlist::create([
//         'user_id' => Auth::id(),
//         'product_id' => $id
//     ]);

//     return response()->json([
//         'success' => true,
//         'message' => 'Added to wishlist'
//     ]);
// }


// public function remove(Request $request, $id)
// {
//       if (!Auth::check()) {
//         return response()->json([
//             'success' => false,
//             'redirect' => url('/login'),
//             'message' => 'Please login to remove items from wishlist'
//         ], 401);
//     }

//     Wishlist::where('user_id', Auth::id())
//         ->where('product_id', $id)
//         ->delete();

//     return response()->json(['success' => true, 'message' => 'Removed from wishlist']);
// }


// WishlistController
public function add(Request $request, $productId)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'redirect' => url('/login'),
            'message' => 'Please login to add items to wishlist'
        ], 200);
    }
     Wishlist::create([
        'user_id' => Auth::id(),
        'product_id' => $productId
    ]);

    // wishlist add logic...
    return response()->json([
        'success' => true,
        'message' => 'Added to wishlist'
    ]);
}

public function remove(Request $request, $productId)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'redirect' => url('/login'),
            'message' => 'Please login to remove items from wishlist'
        ], 200);
    }

    Wishlist::where('user_id', Auth::id())
        ->where('product_id', $productId)
        ->delete();

    // wishlist remove logic...
    return response()->json([
        'success' => true,
        'message' => 'Removed from wishlist'
    ]);
}


    public function wishList(){
        $auth_id = Auth::id();

        $wishlists = Wishlist::with(['user', 'product'])->where('user_id', $auth_id)->get();
        // return $wishlists;
        return view('wishlist', compact('wishlists'));
    }

    public function delete($id){
        $wishlist = Wishlist::find($id);
        $wishlist->delete();
        return redirect()->back();
    }
}
