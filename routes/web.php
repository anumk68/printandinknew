<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BillingAddressController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShippingAddressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SubCatController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;


Route::get('/', [ProductDetailController::class, 'home'])->name('index');
Route::get('/about-us', function () {
    return view('about');
})->name('about.us');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/blog/{slug}', [BlogController::class, 'individual']);
Route::get('/all-blogs', [BlogController::class, 'allBlog'])->name('all.blogs');
Route::get('/shop', [ProductDetailController::class, 'shop'])->name('shop.filter');
// Route::get('/shop/filter', [ProductDetailController::class, 'filter'])->name('shop.filter');
Route::post('/cart/update-qty', [CartController::class, 'updateQty'])->name('cart.updateQty');

    Route::get('/product/{slug}', [ProductDetailController::class, 'individualProduct']);

 Route::get('/cart', [CartController::class, 'viewCart'])->name('cart');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeCart'])->name('cart.remove');

    Route::post('add/cart/{id}', [CartController::class, 'add'])->name('add.cart');
Route::get('/cookie-cart', [CartController::class, 'viewCookieCart']);
Route::post('/stripe/payment-intent', [CheckoutController::class, 'createPaymentIntent'])->name('stripe.paymentIntent');
Route::get('/stripe/success', [CheckoutController::class, 'success'])->name('stripe.success');

  Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
   Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

Route::get('/terms-and-conditions', function(){
    return view('terms');
});
Route::get('/privacy-policy', function(){
    return view('privacy');
});
Route::get('/refund-policy', function(){
    return view('refund');
});



Route::middleware('auth:web')->group(function () {
    Route::get('/my-account/dashboard', [UsersController::class, 'userDashboard']);
    Route::get('/my-account/wishlist', [UsersController::class, 'userWishlist']);
    Route::get('/my-account/downloads',  [UsersController::class, 'userDownloads']);
    Route::get('/wishlist', [WishlistController::class, 'wishList']);
       
    Route::get('/my-account/edit-address',  [UsersController::class, 'editAddress']);
       
    Route::get('/my-account/orders', [UsersController::class, 'userOrders']);
    Route::get('/my-account/edit-address/billing', [UsersController::class, 'userBilling']);
    Route::get('/my-account/edit-address/shipping', [UsersController::class, 'userShipping']);

    Route::get('/my-account/lost-password', function () {
        return view('lost-password');
    });
    Route::get('/my-account/edit-account', [UsersController::class, 'editAccount']);

    Route::post('/wishlist/delete/{id}', [WishlistController::class, 'delete'])->name('wishlist.delete');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('product.review');
 

    Route::post('/signOut', [UsersController::class, 'signOut'])->name('user.signout');
    Route::post('/update/basic/{id}', [UsersController::class, 'updateBasic'])->name('user.update.basic');
    Route::post('/update/pass/{id}', [UsersController::class, 'updatePass'])->name('user.update.pass');
    // shipping address
    Route::post('/shipping_address', [ShippingAddressController::class, 'shippingAddressAdd'])->name('shipping.address')->middleware('auth');
    Route::post('/shipping_delete', [ShippingAddressController::class, 'shippingAddressDelete'])->name('delete.shipping')->middleware('auth');
    Route::post('/billing_address', [BillingAddressController::class, 'billingAddressAdd'])->name('billing.address')->middleware('auth');
    Route::post('/billing_delete', [BillingAddressController::class, 'billingAddressDelete'])->name('delete.billing')->middleware('auth');
    Route::post('/upload-profile', [UsersController::class, 'uploadProfile']);

Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/success/{id}', function ($id) {
    return view('order-success', ['orderId' => $id]);
})->name('order.success');

 
});


// backend routes

Route::post('/register', [UsersController::class, 'store'])->name('user.register');
Route::post('/forget-password', [UsersController::class, 'forget'])->name('user.forget');

Route::post('/signin', [UsersController::class, 'signIn'])->name('user.signin');
Route::get('/login', function () {
    return view('user-sign-page');
})->name('login');
Route::get('/sign', function () {
    return view('sign');
});

Route::get('/forget-password', function () {
    return view('forget-pass');
});


Route::post('/request/query', [ContactController::class, 'store'])->name('request.query');
Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');

Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply.coupon');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// admin panel routes
Route::get('/forgot-password', [AdminController::class, 'showForgotForm'])->name('admin.forgot.form');
Route::post('/forgot-password', [AdminController::class, 'sendForgotPassword'])->name('admin.forgot.send');
Route::get('/wifi-printers', [ProductDetailController::class, 'wifiPrinters'])->name('wifi.filter');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login']);
    Route::post('/login', [AdminController::class, 'access'])->name('login.admin');
    // Route::post('/login', [AdminController::class, 'storeLogin'])->name('login.admin');

     Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout.admin');
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        // users
        Route::get('/allusers/view', [UsersController::class, 'allUsers'])->name('admin.users.view');

        // products 
        Route::get('/products/create', [ProductDetailController::class, 'create'])->name('admin.products.create');
        Route::post('/products/store', [ProductDetailController::class, 'store'])->name('admin.products.store');
        Route::get('/products/view', [ProductDetailController::class, 'view'])->name('admin.products.view');
        Route::get('/products/edit/{id}', [ProductDetailController::class, 'edit'])->name('admin.products.edit');
        Route::post('/products/update/{id}', [ProductDetailController::class, 'update'])->name('admin.products.update');
        Route::post('/products/delete/{id}', [ProductDetailController::class, 'delete'])->name('admin.products.delete');
        Route::post('/products/image/delete/{id}', [ProductDetailController::class, 'update'])->name('admin.products.image.delete');

        //catgory routes
        Route::get('/category/create', [CategoryController::class, 'index'])->name('admin.category.index');
        Route::post('/category/store', [CategoryController::class, 'store'])->name('admin.category.store');
        Route::get('/category/view', [CategoryController::class, 'view'])->name('admin.category.view');
        Route::post('/category/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
        Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');

        //Sub catgory routes
        Route::get('/subcat/create', [SubCatController::class, 'index'])->name('admin.subcat.index');
        Route::post('/subcat/store', [SubCatController::class, 'store'])->name('admin.subcat.store');
        Route::get('/subcat/view', [SubCatController::class, 'view'])->name('admin.subcat.view');
        Route::post('/subcat/delete/{id}', [SubCatController::class, 'delete'])->name('admin.subcat.delete');
        Route::get('/subcat/edit/{id}', [SubCatController::class, 'edit'])->name('admin.subcat.edit');
        Route::post('/subcat/update/{id}', [SubCatController::class, 'update'])->name('admin.subcat.update');


        // reviews routes
        Route::get('/reviews/view', [ReviewController::class, 'index'])->name('admin.review.index');
        Route::get('/reviews/approve', [ReviewController::class, 'indexApprove'])->name('admin.review.approved');
        Route::post('/reviews/approve/{id}', [ReviewController::class, 'approve'])->name('admin.review.approve');
        Route::post('/reviews/reject/{id}', [ReviewController::class, 'reject'])->name('admin.review.reject');
        Route::get('/reviews/reject', [ReviewController::class, 'indeXReject'])->name('admin.review.rejected');

        //  wishlist routes

        // contact query routes
        Route::get('/contact/index', [ContactController::class, 'index'])->name('admin.contact.index');
        Route::get('/contact/view/{id}', [ContactController::class, 'view'])->name('admin.contact.view');
        Route::get('/contact/approve', [ContactController::class, 'approved'])->name('admin.contact.approved');
        Route::get('/contact/reject', [ContactController::class, 'rejected'])->name('admin.contact.rejected');

        Route::post('/contact/update/{id}', [ContactController::class, 'update'])->name('admin.contact.update');

        //   commend route

        Route::post('comment/approve/{id}', [CommentController::class, 'approve'])->name('admin.comment.approve');
        Route::post('comment/reject/{id}', [CommentController::class, 'reject'])->name('admin.comment.reject');

        Route::get('comment/index', [CommentController::class, 'indx'])->name('admin.comment.index');
        Route::get('comment/rejected', [CommentController::class, 'rejected'])->name('admin.comment.rejected');
        Route::get('comment/approved', [CommentController::class, 'approved'])->name('admin.comment.approved');

        // blog routes

        Route::get('/blog/create', [BlogController::class, 'index'])->name('admin.blog.create');
        Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('admin.blog.edit');
        Route::post('/blog/create', [BlogController::class, 'store'])->name('admin.blog.store');
        Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('admin.blog.update');
        Route::post('/blog/delete/{id}', [BlogController::class, 'delete'])->name('admin.blog.delete');
        Route::get('/blog/view', [BlogController::class, 'view'])->name('admin.blog.view');

           //coupons create
    Route::get('/coupon/create', [CouponController::class, 'create']);
    Route::get('/coupon/view', [CouponController::class, 'view'])->name('admin.coupon.view');
    Route::post('/coupon/create', [CouponController::class, 'store'])->name('admin.coupon.store');
    Route::get('/coupon/edit/{id}', [CouponController::class, 'edit'])->name('admin.coupon.edit');
    Route::post('/coupon/delete/{id}', [CouponController::class, 'delete'])->name('admin.coupon.delete');
    Route::post('/coupon/update/{id}', [CouponController::class, 'update'])->name('admin.coupon.update');

// orders route
    Route::get('/order/view', [OrderController::class, 'adminView'])->name('admin.orders.view');
    Route::get('/order/show/{id}', [OrderController::class, 'adminShow'])->name('admin.orders.show');
    Route::post('/order/update', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

// admin password
// Route::get('/password', [AdminController::class, 'newPassword'])->name('new.password');


    });


});
