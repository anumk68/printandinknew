<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;
use App\Models\Comment;

class BlogController extends Controller
{
    public function index(){
        return view('admin.blogs.create');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'tags' => 'required',           
            'image' => 'required|mimes:png,jpg,jpeg,webp',
            'content' => 'required',
        ]);
      
        $image = $request->file('image');
        $imageName = 'blogs/'.time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('blogs'), $imageName);
        
        $blog = Blog::create([
            'content' => $request->content,
            'slug' => Str::slug($request->title),
            'title' => $request->title,
            'tags' => json_encode($request->tags),           
            'image' => $imageName,
        ]);
        return redirect()->back()->with('success', 'Blog created successfully!');
    }

    public function view(){
        $blogs = Blog::all();
        return view('admin.blogs.view', compact('blogs'));
    }

   public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'tags' => 'required|array',            
            'image' => 'nullable|mimes:png,jpg,jpeg,webp',
            'content' => 'required',
        ]);

        $data = [
            'title' => Str::slug($request->title),
            'title' => $request->title,
            'content' => $request->content,
            'tags' => json_encode($request->tags),           
        ];

       if ($request->hasFile('image')) {
  
    if ($blog->image && file_exists(public_path('blogs/' . $blog->image))) {
        unlink(public_path('blogs/' . $blog->image));
    }

   
    $image = $request->file('image');
    $imageName = 'blogs/'.time() . '.' . $image->getClientOriginalExtension();
    $image->move(public_path('blogs'), $imageName);

    $data['image'] = $imageName; 
}


        $blog->update($data);

        return redirect()->route('admin.blog.view')->with('success', 'Blog updated successfully!');
    }

    public function delete($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('admin.blog.view')->with('success', 'Blog deleted successfully!');
    }

public function allBlog()
{
    $blogs = Blog::withCount('comment')->paginate(12); 
    return view('all-blog', compact('blogs'));
}


     public function individual($slug){
        $blog = Blog::with('comment')->where('slug', $slug)->firstOrFail();  
        $commentCount = $blog->comment->count();
        $blogs = Blog::all();
        
        return view('single-blog', compact(['blog', 'blogs', 'commentCount']));
    }

}
