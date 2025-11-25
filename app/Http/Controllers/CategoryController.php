<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
        ]);

        $category = Category::create([
            'category' => $request->category,
            'category_slug' => Str::slug($request->category)
        ]);
        if ($category) {
            return redirect('/admin/category/view')->with('success', 'Created new category');
        } else {
            return redirect('/admin/category/view')->with('error', 'Category not created');
        }
    }

  

public function view(Request $request)
{
    $query = Category::query();

    if ($request->filled('search')) {
        $query->where('category', 'LIKE', '%' . $request->search . '%');
    }

    $category = $query->orderBy('id', 'DESC')->paginate(10);

    return view('admin.category.view', compact('category'));
}


    public function delete(Request $request, $id)
    {
        $category = Category::find($id);
        if ($category->delete()) {
            return redirect()->back()->with('success', 'Delete category successfully');
        }
    }
    public function edit($id)
    {
        $category = Category::find($id);
        return view('admin.category.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required'
        ]);
        $u_cat = Category::find($id);
        $u_cat->category = $request->category;
        $u_cat->category_slug = Str::slug($request->category);
        if ($u_cat->save()) {
            return redirect()->back()->with('success', 'Update category successfully');
        } else {
            return redirect()->back()->with('error', 'Category not updated');
        }
    }
}
