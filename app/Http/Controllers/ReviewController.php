<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['product', 'user'])->get();
        // return $reviews;
        return view('admin.reviews.view-pending-reviews', compact('reviews'));
    }
    public function indexApprove()
    {
        $reviews = Review::with(['product', 'user'])->get();
        // return $reviews;
        return view('admin.reviews.view-approve-reviews', compact('reviews'));
    }

    public function indeXReject(){
          $reviews = Review::with(['product', 'user'])->get();
        // return $reviews;
        return view('admin.reviews.view-reject-reviews', compact('reviews'));
    }

   public function store(Request $request)
{
    $user_id = Auth::id();
    $request->validate([
        'rating' => 'required|integer|in:1,2,3,4,5',
        'review' => 'required|string',
    ]);

    $review = Review::create([
        'rating' => $request->rating,
        'review' => $request->review,
        'user_id' => $user_id,
        'product_id' => $request->product_id,
        'status' => 'Pending'
    ]);

    $review->load('user');
    
   if ($request->ajax()) {
    return response()->json([
        'status' => 'success',
        'html' => view('partials.review', compact('review'))->render(),
        'count' => $review->product->reviews()->count() 
    ]);
}


    return redirect()->back();
}

    public function reject(Request $request, $id)
    {
        $review = Review::find($id);
        $review->status = 'Rejected';
        if ($review->save()) {
            return redirect()->back()->with('success', 'Rejected review successfully');
        } else {
            return redirect()->back()->with('error', 'Review not rejected');
        }
    }
    public function approve(Request $request, $id)
    {
        $review = Review::find($id);
        $review->status = 'Approved';
        if ($review->save()) {
            return redirect()->back()->with('success', 'Approved review successfully');
        } else {
            return redirect()->back()->with('error', 'Review not approved');
        }
    }
}
