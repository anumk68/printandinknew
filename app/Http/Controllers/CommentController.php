<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'blog_id' => 'required|exists:blogs,id',
        'comment' => 'required|string|max:1000',
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
    ]);

    Comment::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Your comment has been submitted successfully!'
    ]);
}


    public function indx(){
        $comments = Comment::where('status', 'Pending')->get();
        // return $comments;
        return view('admin.comment.index', compact('comments'));
    }
    
      public function approved(){
        $comments = Comment::where('status', 'Approved')->get();
        return view('admin.comment.approved', compact('comments'));
    }
      public function rejected(){
        $comments = Comment::where('status', 'Rejected')->get();
        return view('admin.comment.rejected', compact('comments'));
    }
      public function approve($id){
        $comments = Comment::find($id);
$comments->status = 'Approved';
if($comments->save()){

        return redirect()->back()->with('success', 'Approved successfully');
}else{
        return redirect()->back()->with('error', 'Not approved');

}
    }
       public function reject($id){
        $comments = Comment::find($id);
$comments->status = 'Rejected';
if($comments->save()){

        return redirect()->back()->with('success', 'Rejected successfully');
}else{
        return redirect()->back()->with('error', 'Not rejected');

}
    }


}
