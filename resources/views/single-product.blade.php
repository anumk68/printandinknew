@extends('layout.app')

@section('section')
    <div class="container top-banner-bg-style">
        <div class="row pt-3 pb-4">
            <div class="col-6 text-light">Ink</div>
            <div class="col-6 text-light text-end"><i class="fa-regular fa-house"></i> Home <i
                    class="fa-solid fa-angle-right"></i> Ink</div>
        </div>
        <div class="row pt-5">
            <div class="col-4"></div>
            <div class="col-4 text-light">
                <form action="" method="post">
                    <label> Sort by:</label>
                    <select name="" id="" class="form-control-custom">
                        <option value="">Popularity</option>
                        <option value="">Low - High Price</option>
                        <option value="">High - Low Price</option>
                        <option value="">Average Rating</option>
                        <option value="">A - Z Order</option>
                        <option value="">Z - A Order</option>
                    </select>
                    <label for=""> of 12 products</label>
                </form>
            </div>
            <div class="col-2 text-center text-light">1/1</div>
            <div class="col-2 text-end text-light">
                <span class="switch-btn-span1 add-active1">
                    <i style="font-size:24px" class="fa">&#xf009;</i>
                </span>
                <span class="switch-btn-span2">
                    <i style="font-size:24px" class="fa">&#xf00b;</i>
                </span>
            </div>
        </div>
    </div>
    <div class="container px-5 py-5">
        <div class="row">
            <div class="col-4 left-side-category-filter-out">
                <div class="left-side-category-filter">
                    <div class="filter-section">
                        <h5>Categories</h5>
                        <div class="filter-item">
                            <div class="filter-header">
                                <span>Ink</span><span class="icon-style">
                                    <i class="fa-solid fa-angle-down"></i></span>
                            </div>
                            <div class="filter-content">
                                <form action="" method="post">
                                    <div class="search-input-style">
                                        <input type="search" name="" id="" class="search-input-s"
                                            placeholder="Search">
                                        <div class="attach-mgni-glass"><span><i
                                                    class="fa-solid fa-magnifying-glass"></i></span></div>
                                    </div>
                                </form>
                                <ul class="">
                                    <li>View all <span class="bdge-count-style">0</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="filter-item">
                            <div class="filter-header">
                                <span>Office Paper Products</span><span class="icon-style"> <i
                                        class="fa-solid fa-angle-down"></i></span>
                            </div>
                            <div class="filter-content">
                                <form action="" method="post">
                                    <div class="search-input-style">
                                        <input type="search" name="" id="" class="search-input-s"
                                            placeholder="Search">
                                        <div class="attach-mgni-glass"><span><i
                                                    class="fa-solid fa-magnifying-glass"></i></span></div>
                                    </div>
                                </form>
                                <ul class="">
                                    <li>View all <span class="bdge-count-style">0</span></li>
                                    <li>Paper <span class="bdge-count-style">0</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="filter-item">
                            <div class="filter-header">
                                <span>Printer Papers</span><span class="icon-style"> <i
                                        class="fa-solid fa-angle-down"></i></span>
                            </div>
                            <div class="filter-content">
                                <form action="" method="post">
                                    <div class="search-input-style">
                                        <input type="search" name="" id="" class="search-input-s"
                                            placeholder="Search">
                                        <div class="attach-mgni-glass"><span><i
                                                    class="fa-solid fa-magnifying-glass"></i></span></div>
                                    </div>
                                </form>
                                <ul class="">
                                    <li>View all <span class="bdge-count-style">0</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="filter-item">
                            <div class="filter-header">
                                <span>Printers</span><span class="icon-style"> <i class="fa-solid fa-angle-down"></i></span>
                            </div>
                            <div class="filter-content">
                                <form action="" method="post">
                                    <div class="search-input-style">
                                        <input type="search" name="" id="" class="search-input-s"
                                            placeholder="Search">
                                        <div class="attach-mgni-glass"><span><i
                                                    class="fa-solid fa-magnifying-glass"></i></span></div>
                                    </div>
                                </form>
                                <ul class="">
                                    <li>View all <span class="bdge-count-style">0</span></li>
                                    <li>Brother Printers <span class="bdge-count-style">0</span></li>
                                    <li>Canon Printers <span class="bdge-count-style">0</span></li>
                                    <li>Epson Printers <span class="bdge-count-style">0</span></li>
                                    <li>hp printers <span class="bdge-count-style">0</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="top-border-addit">
                            <div class="price-filter">
                                <h3>Price</h3>

                                <div class="slider-wrapper">
                                    <div class="tooltips">
                                        <span id="min-tooltip" class="tooltip">$11</span>
                                        <span id="max-tooltip" class="tooltip">$37</span>
                                    </div>
                                    <div class="range-slider">
                                        <input type="range" id="min-range" min="11" max="37"
                                            value="11" step="1">
                                        <input type="range" id="max-range" min="11" max="37"
                                            value="37" step="1">
                                    </div>
                                    <div class="ticks">
                                        <span>11</span>
                                        <span>18</span>
                                        <span>24</span>
                                        <span>31</span>
                                        <span>37</span>
                                    </div>
                                </div>

                                <div class="price-inputs">
                                    <div class="input-box">
                                        <span>$</span>
                                        <input type="number" id="min-input" value="11" min="11"
                                            max="37">
                                    </div>
                                    <div class="input-box">
                                        <span>$</span>
                                        <input type="number" id="max-input" value="37" min="11"
                                            max="37">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="top-border-addit">
                            <h5>Size</h5>
                            <form action="" method="post">
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">2 Pack<span
                                        class="bdge-count-style">0</span></label>
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">4 Pack<span
                                        class="bdge-count-style">0</span></label>
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">4-Colours Multipack<span
                                        class="bdge-count-style">0</span></label>
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">Pack of 2<span
                                        class="bdge-count-style">0</span></label>
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">Standard (Pack of 1)<span
                                        class="bdge-count-style">0</span></label>
                                <input type="checkbox" name="" id="">
                                <label for="" class="form-label-custom">Standard Capacity<span
                                        class="bdge-count-style">0</span></label>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-8">
                <div class="products-card d-flex justify-space-between flex-wrap">
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"> <img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/41DShfMP6KL._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button>
                                  </form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"> <img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/41UqPbXJzrL._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"><img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/41lgj0+XLBL._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"><img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/51M6jj-TB8L._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"><img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/51M6jj-TB8L._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"><img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/51J44W56XTL._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>

                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"><img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/41RJFpdt27L._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>
                    <div class="card-custom-design w-32 text-start">
                        <div class="cit1"> <img class="card-img-top"
                                src="https://m.media-amazon.com/images/I/41DShfMP6KL._SS350_.jpg" alt="Title"
                                width="" height="" /></div>
                        <div class="card-body p-3">
                            <small class="font-litte-lite">Copy and Printing Paper, Paper,</small>
                            <p class="card-title font-litle-small">HP Printer Paper, Premium A4 Paper, 210x297mm, 80gsm, 5
                                Ream
                                Carton, 2500
                                Sheets
                                –
                                FSC Certified Copy Paper, 5 Count…</p>
                            <p class="card-text">$31.90</p>
                            <div class="bold without-o-card">
                                <p class="text-danger"><i class="fa-regular fa-heart text-danger"></i>Add to wishlist</p>
                            </div>
                            <div class="bold with-o-card">
                                  <form action="{{ route('add.cart', $inProduct->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                <input type="number" name="qty" id="add_to_cart_input" min="1"  value="1">
                                <button class="addtocart">Add to cart</button></form>
                                <button class="quickview">View</button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
