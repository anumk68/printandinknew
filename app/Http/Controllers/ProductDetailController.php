<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Models\Cart;
use App\Models\Blog;
use App\Models\Wishlist;
use App\Models\Review;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class ProductDetailController extends Controller
{
    public function create()
    {
        // $get_sub_cat = SubCategory::all();
         $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'title' => 'required',
            'desc' => 'required',
            'qty' => 'required',
            'price' => 'required',
            'size' => 'required',
            'additional_info' => 'required',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp,gif',
            'images' => 'required|array',
            'category' => 'required|array',
            'category.*' => 'string|max:255',
        ]);

        $product = new Product();
        $product->slug =  Str::slug($request->title);
        $product->title =  $request->title;
        $product->desc =  $request->desc;
        $product->qty =  $request->qty;
        $product->price =  $request->price;
        $product->size =  $request->size;
        $product->size_slug = Str::slug($request->size);

        $product->additional_info = $request->additional_info;
        if ($product->save()) {

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {                  
       // $imageName = time().'.'.$image->getClientOriginalExtension();
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('products'), $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'file_path' => 'products/'.$imageName,
                    ]);
                }
            }
            $product->categories()->attach($request->category);
        }
        // echo "success in insert ";
        return redirect('/admin/products/view')->with('success', 'New product add successfully');
    }
    
   public function view(Request $request)
{
    $products = Product::with(['categories', 'images'])->get();

    $categories = Category::all();

    return view('admin.products.view', compact('products', 'categories'));
}



  public function edit($id)
    {
        $products = Product::where('id', $id)->first();
        //  $get_sub_cat = SubCategory::all();
          $categories = Category::all();
        //  return $get_sub_cat;
        return view('admin.products.edit', compact(['products', 'categories']));
    }
  public function update(Request $request, $id)
{
    
    $request->validate([
        'title' => 'required|string|max:255',
        'desc' => 'nullable|string',
        'qty' => 'required|integer',
        'price' => 'required|numeric',
        'size' => 'required|string',
        // 'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $product = Product::findOrFail($id);

    
    $product->title = $request->title;
    $product->desc = $request->desc;
    $product->qty = $request->qty;
    $product->price = $request->price;
    $product->size = $request->size;
    $product->size_slug = Str::slug($request->size);
    $product->additional_info = $request->additional_info;

    if ($product->save()) {

       
        if ($request->hasFile('images')) {
          
            foreach ($product->images as $oldImage) {
                $oldImagePath = public_path('products/' . $oldImage->file_path);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                $oldImage->delete();
            }

            // Upload new images
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('products'), $imageName);

                ProductImage::create([
                    'product_id' => $product->id,
                    'file_path' => 'products/'.$imageName,
                ]);
            }
        }

        // Sync categories
        if ($request->has('category')) {
            $product->categories()->sync($request->category);
        }
    }

   $page = $request->input('page', 1);

    return redirect()->to("/admin/products/view?page=".$page)
                     ->with('success', 'Product updated successfully');

}

 public function delete($id)
{
    $product = Product::findOrFail($id);

    $product->reviews()->delete();

    $product->categories()->detach();
    $product->delete();

    return redirect('/admin/products/view')->with('success', 'Product deleted successfully');
}


   

    public function individualProduct($slug)
{
        
    $inProduct = Product::where('slug', $slug)
        ->with('categories', 'images', 'reviews.user', 'wishlist')
        ->firstOrFail();
          
    $categoryIds = $inProduct->categories->pluck('id')->toArray();

   $relatedProducts = Product::whereHas('categories', function ($q) use ($categoryIds) {
        $q->whereIn('categories.id', $categoryIds);
    })
    ->where('id', '!=', $inProduct->id)
    ->with('images')
    ->distinct() 
    ->take(4) 
    ->get();   

    return view('view-single-product', compact('inProduct', 'relatedProducts'));
}


public function shop(Request $request)
{
    $query = Product::with(['categories', 'images']);
   
$selectedCategories = $request->cat ?? [];
$selectedSizes = $request->size ?? [];

if ($request->filled('search')) {
    $search = $request->search;

    // Find category IDs matching search keyword
    $matchedCatIds = Category::where('category', 'like', "%{$search}%")
                        ->pluck('id')
                        ->toArray();

    // Merge with any manually selected categories
    $selectedCategories = array_unique(array_merge($selectedCategories, $matchedCatIds));
  // 🔹 Size matching
    $matchedSizes = Product::where('size', 'like', "%{$search}%")
                    ->pluck('size_slug')
                    ->toArray();
    $selectedSizes = array_unique(array_merge($selectedSizes, $matchedSizes));

    // 🔹 Product query
    $query->where(function ($q) use ($search) {
        $q->where('title', 'like', "%{$search}%")
          ->orWhere('desc', 'like', "%{$search}%")
          ->orWhereHas('categories', function ($cq) use ($search) {
              $cq->where('category', 'like', "%{$search}%");
          });
    });
}


    // 🏷️ Category filter
    if ($request->filled('cat')) {
        $CatIds = (array) $request->cat;
        $query->whereHas('categories', function ($q) use ($CatIds) {
            $q->whereIn('id', $CatIds);
        });
    }

// 📏 Size filter
if ($request->filled('size')) {
    $sizes = (array) $request->size;
    $query->whereIn('size_slug', $sizes);
}

    

    // 💰 Price filter
    $minPrice = $request->min_range !== null && $request->min_range !== ''
        ? (int) $request->min_range
        : null;

    $maxPrice = $request->max_range !== null && $request->max_range !== ''
        ? (int) $request->max_range
        : null;

    if ($minPrice !== null && $maxPrice !== null) {
        // swap if wrong order
        if ($minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }
        $query->whereBetween('price', [$minPrice, $maxPrice]);
    } elseif ($minPrice !== null) {
        $query->where('price', '>=', $minPrice);
    } elseif ($maxPrice !== null) {
        $query->where('price', '<=', $maxPrice);
    }

    // 📄 Pagination
    $products = $query->paginate(12);
    $products->appends($request->all());

    // 📂 Sidebar data
    $cat = Category::with('subcat')->get();
     $allSizes = Product::select('size', 'size_slug')
    ->distinct()
    ->get();

    // 🛒 Cart flag (mark if already added)
    // foreach ($products as $product) {
    //     $product->cart_added = Auth::check()
    //         ? Cart::where('user_id', Auth::id())
    //               ->where('product_id', $product->id)
    //               ->exists()
    //         : false;
    // }
    $cookie_id = $request->cookie('cart_cookie');
    $user_id = Auth::id();
 
    $products->getCollection()->transform(function ($product) use ($user_id, $cookie_id) {
        $product->cart = Cart::where('product_id', $product->id)
            ->where(function ($q) use ($user_id, $cookie_id) {
                if ($user_id) {
                    $q->where('user_id', $user_id);
                } else {
                    $q->where('cookie_id', $cookie_id);
                }
            })
            ->exists();
        return $product;
    });

    // return view('shop', compact('products', 'cat'));
    return view('shop', compact('products', 'cat', 'allSizes', 'selectedCategories', 'selectedSizes'));

}


public function home(Request $request)
{  
    $blogs = Blog::latest()->take(3)->get();
    $products = Product::with(['categories', 'images', 'cart'])->paginate(4);
   
    $cookie_id = $request->cookie('cart_cookie');
    $user_id = Auth::id();

    // Add cart flag
    $products->getCollection()->transform(function ($product) use ($user_id, $cookie_id) {
        $product->cart = Cart::where('product_id', $product->id)
            ->where(function ($q) use ($user_id, $cookie_id) {
                if ($user_id) {
                    $q->where('user_id', $user_id);
                } else {
                    $q->where('cookie_id', $cookie_id);
                }
            })
            ->exists();
        return $product;
    });

    // ✅ Best Selling Products
    $bestSellingProducts = Product::with(['categories', 'images'])
        ->withSum('orderItems as total_sold', 'qty')
        ->orderByDesc('total_sold')
        ->take(4)
        ->get();

    // ✅ Top 1 best selling product
    $topSellingProduct = Product::with(['categories', 'images'])
        ->withSum('orderItems as total_sold', 'qty')
        ->orderByDesc('total_sold')
        ->first();

    // ✅ Latest added product
    $latestProduct = Product::with(['categories', 'images'])
        ->latest()
        ->first();

    // ✅ Top Rated Product
 $topRatedProduct = Product::with(['categories', 'images'])
    ->select('products.id', 'products.title', 'products.slug', 'products.price') // ✅ specify columns
    ->selectRaw('AVG(reviews.rating) as avg_rating')
    ->join('reviews', 'products.id', '=', 'reviews.product_id')
    ->where('reviews.status', 'Approved')
    ->groupBy('products.id', 'products.title', 'products.slug', 'products.price') // ✅ group by required fields
    ->orderByDesc('avg_rating')
    ->first();

    // Attach custom attributes into products object
    $products->bestSellingProducts = $bestSellingProducts;
    $products->topSellingProduct = $topSellingProduct;
    $products->latestProduct = $latestProduct;
    $products->topRatedProduct = $topRatedProduct;

    return view('index', compact(['products', 'blogs']));
}


public function wifiPrinters(Request $request)
{
    // DO NOT rename these
    $allSizes = Product::select('size', 'size_slug')->distinct()->get();
    $query = Product::with(['categories', 'images']);
    // Search (grouped properly so baaki filters ignore na ho)
    if ($request->filled('search')) {
 
        $search = $request->search;
        $labels = [
            'laser-printers' => 'Laser Printers',
            'printers'       => 'All Printers',
            'wifi-printers'  => 'wifi-printers', 
            'hp-printers'  =>  'HP Printers',
            'brother-printers'  =>  'Brother Printers',
            'epson-printers'  =>  'Epson Printers',
            'canon-printers'  =>  'Canon Printers',
        ];
        $search = $labels[$search] ?? $search;
 
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}")
              ->orWhere('desc', 'like', "%{$search}")
              ->orWhereHas('categories', function ($cq) use ($search) {
                  $cq->where('category', 'like', "%{$search}");
              });
        });
        }
    // Category filter (many-to-many, so whereHas)
    if ($request->filled('cat')) {
        $CatIds = (array) $request->cat;
        $query->whereHas('categories', function ($q) use ($CatIds) {
            $q->whereIn('id', $CatIds);
        });
    }
    // Price range (with sane defaults + swap if wrong)
    if ($request->filled('min_range') || $request->filled('max_range')) {
        $minP = Product::min('price');
        $maxP = Product::max('price');
        $minPrice = $request->min_range !== null && $request->min_range !== '' ? (float) $request->min_range : $minP;
        $maxPrice = $request->max_range !== null && $request->max_range !== '' ? (float) $request->max_range : $maxP;
        if ($minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }
        $query->whereBetween('price', [$minPrice, $maxPrice]);
    }
    // Size filter
    if ($request->filled('sizes')) {
        $sizes = (array) $request->sizes; // array of size slugs
        $query->whereIn('size_slug', $sizes);
    }
    // Pagination
    $products = $query->paginate(12);
    $products->appends($request->all());
    // Sidebar data (DO NOT rename)
    $cat = Category::with('subcat')->get();
    $minPrice = Product::min('price');
    $maxPrice = Product::max('price');
    // Cart flag
    // foreach ($products as $product) {
    //     $product->cart_added = Auth::check()
    //         ? Cart::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
    //         : false;
    // }
 
    // 🛒 Cart flag (mark if already added)
    $cookie_id = $request->cookie('cart_cookie');
    $user_id = Auth::id();
 
    $products->getCollection()->transform(function ($product) use ($user_id, $cookie_id) {
        $product->cart = Cart::where('product_id', $product->id)
            ->where(function ($q) use ($user_id, $cookie_id) {
                if ($user_id) {
                    $q->where('user_id', $user_id);
                } else {
                    $q->where('cookie_id', $cookie_id);
                }
            })
            ->exists();
        return $product;
    });
    return view('wifi-printers', compact('products', 'cat', 'minPrice', 'maxPrice', 'allSizes'));
}

}
