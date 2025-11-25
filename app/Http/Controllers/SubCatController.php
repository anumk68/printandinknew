<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCatController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.subcat.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_id' => 'required',
            'sub_category' => 'required',
        ]);

        $subcat = SubCategory::create([
            'cat_id' => $request->cat_id,
            'sub_category' => $request->sub_category,
            'sub_cat_slug' => Str::slug($request->sub_category),
        ]);

        if ($subcat) {
            return redirect()->back()->with('success', 'Created sub category successfully');
        } else {
            return redirect()->back()->with('error', 'Sub category not created');
        }
    }

  

public function view(Request $request)
{
    $query = SubCategory::with('category');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('sub_category', 'like', "%$search%")
              ->orWhereHas('category', function($q) use ($search) {
                  $q->where('category', 'like', "%$search%");
              });
    }

    $subcat = $query->get();

    return view('admin.subcat.view', compact('subcat'));
}













    public function edit($id)
    {
        $subcat = SubCategory::with('category')->findOrFail($id);

        $categories = Category::all();

        return view('admin.subcat.edit', compact('subcat', 'categories'));
    }

      public function update(Request $request, $id)
    {
        $subcat = SubCategory::findOrFail($id);
        $request->validate([
            'cat_id' => 'required',
            'sub_category' => 'required',
        ]);

        $subcat->update([
            'cat_id' => $request->cat_id,
            'sub_category' => $request->sub_category,
            'sub_cat_slug' => Str::slug($request->sub_category),
        ]);

        if ($subcat) {
            return redirect('admin/subcat/view')->with('success', 'Updated sub category successfully');
        } else {
            return redirect()->back()->with('error', 'Sub category not updated');
        }
    }
    public function delete(Request $request, $id){
        $subcat = SubCategory::findOrFail($id);
        if($subcat->delete()){
            return redirect()->back()->with('success', 'Sub category deleted successfully');
        }else{
            return redirect()->back()->with('error', 'Sub category not deleted');
        }
    }
}
