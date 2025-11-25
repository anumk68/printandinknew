<footer class="bg-dark text-light pt-5 pb-3">
    <div class="container">
        <div class="row text-center text-md-start">
            <!-- Column 1 -->
            <div class="col-lg-5 col-md-6 mb-4 padding-desk">
                <div class="bg-white p-0 rounded me-2 mb-3 web-icon-logo place-centr">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('public/logo/inkshop-logo.png') }}" alt="">
                    </a>
                </div>
                <p class="">
                    We provide high-quality printers, inks, and office essentials at competitive prices. With secure
                    payments, fast delivery, and reliable support, we make shopping hassle-free and straight forward.
                </p>

            </div>

            <!-- Column 2 -->
            <div class="col-lg-2 col-md-6 col-sm-6 col-6 mb-4">
                <h3 class="fw-bold mb-3">Menu</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-light text-decoration-none d-block mb-2">Home</a></li>
                    <li><a href="{{ url('about-us') }}" class="text-light text-decoration-none d-block mb-2">About
                            us</a></li>
                    <li><a href="{{ url('shop') }}" class="text-light text-decoration-none d-block mb-2">Shop</a>
                    </li>
                    <li><a href="{{ url('contact') }}" class="text-light text-decoration-none d-block mb-2">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div class="col-lg-2 col-md-6 col-sm-6 col-6 mb-4">
                <h3 class="fw-bold mb-3">Links</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ url('all-blogs') }}" class="text-light text-decoration-none d-block mb-2">Blogs</a>
                    </li>
                    <li><a href="{{ url('terms-and-conditions') }}"
                            class="text-light text-decoration-none d-block mb-2">Terms</a>
                    </li>
                    <li><a href="{{ url('privacy-policy') }}"
                            class="text-light text-decoration-none d-block mb-2">Privacy Policy</a>
                    </li>
                    <li><a href="{{ url('refund-policy') }}" class="text-light text-decoration-none d-block mb-2">Refund
                            Policy</a>
                    </li>
                </ul>
            </div>

            <!-- Column 4 -->
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="fw-bold mb-3">Contact</h3>
                {{-- <p class="small"><i class="fas fa-map-marker-alt me-2"></i>123 Rue du Bien-être<br>75000 Paris, France</p>
        <p class="small"><i class="fas fa-phone-alt me-2"></i>+33 1 23 45 67 89<br>Lun-Ven, 9h-18h</p> --}}
                <p class="small">
                    <a href="mailto:contact@printandink.online"><i
                            class="fas fa-envelope me-2"></i>contact@printandink.online</a>
                </p>

                <!-- Newsletter -->
                {{-- <form class="d-flex mt-3">
          <input type="email" class="form-control rounded-pill me-2" placeholder="Votre email">
          <button class="btn theme-bc-blue  text-white rounded-pill">Submit</button>
        </form> --}}
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <button id="backToTop" class="btn theme-bc-blue  text-light  position-fixed"
        style="bottom:20px; right:20px; display:none;">
        <i class="fas fa-arrow-up"></i>
    </button>
</footer>



@auth
    <div class="bottom-navbar-style mobile_view_only">
        <div class="">
            <ul>
                @if (Request::is('shop'))
                    <li class="filterToggle">
                        <i class="fa fa-filter"></i>
                    </li>
                @endif

                <li class="">
                    <a href="{{ url('wishlist') }}">
                        <i class="fa fa-heart"></i></a>
                </li>
                <li class="menuToggle">
                    <i class="fa fa-bars"></i>
                </li>
                <li class="">
                    <a href="{{ url('/cart') }}">
                        <i class="fa fa-shopping-cart"></i></a>
                </li>
            </ul>
        </div>
    </div>
@endauth




@include('layout.script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on("submit", ".add-to-cart-form", function(e) {
        e.preventDefault();

        let form = $(this);
        let actionUrl = form.attr("action");
        let formData = form.serialize();
        let productId = form.data("id");

        $.ajax({
            url: actionUrl,
            type: "POST",
            data: formData,
            success: function(response) {
                if (response.status === "success") {
                    let btn = $(".cart-btn-" + productId);

                    btn.removeClass("btn-style text-light")
                        .addClass("btn-success")
                        .prop("disabled", true)
                        .text("Carted");

                    if ($("#cart-count").length) {
                        $("#cart-count").text(response.cart_count);
                    }
                    $("#header-cart-wrapper").html(response.header_html);
                    $("#mobile-cart-wrapper").html(response.mobile_html);

                    if ($("#cart-count").length) {
                        $("#cart-count").text(response.cart_count);
                    }
                }
            },
            error: function() {
                alert("Something went wrong, please try again.");
            }
        });
    });
</script>




<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".ajax-wishlist-form").forEach(form => {
            form.addEventListener("submit", function(e) {
                e.preventDefault();

                let productId = this.dataset.id;
                let type = this.dataset.type;
                let url = this.getAttribute("action");
                let formData = new FormData(this);

                fetch(url, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": formData.get("_token"),
                            "Accept": "application/json"
                        },
                        body: formData
                    })
                    .then(async res => {
                        if (!res.ok) {
                            let text = await res.text();
                            throw new Error(text);
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (!data) return;

                        if (data.success) {

                            let btn = document.querySelector(".wishlist-btn-" + productId);

                            if (type === "add") {
                                btn.innerHTML = `<i class="fa fa-heart text-danger"></i>`;
                                btn.classList.remove("btn-outline-secondary");
                                btn.classList.add("btn-outline-danger");
                                this.dataset.type = "remove";
                                this.setAttribute("action",
                                    `/wishlist/remove/${productId}`);
                            } else {
                                btn.innerHTML = `<i class="fa fa-heart"></i>`;
                                btn.classList.remove("btn-outline-danger");
                                btn.classList.add("btn-outline-secondary");
                                this.dataset.type = "add";
                                this.setAttribute("action", `/wishlist/add/${productId}`);
                            }
                        } else {

                            if (data.redirect) {
                                alert(data.message);
                                window.location.href = data.redirect;
                            } else {
                                alert(data.message || "Something went wrong!");
                            }
                        }
                    })

                    .catch(err => console.error("Wishlist Error:", err));
            });
        });
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("basic-acc-form");
        const msgBox = document.getElementById("basic-acc-msg");

        form.addEventListener("submit", function(e) {
            e.preventDefault();

            let url = this.getAttribute("action");
            let formData = new FormData(this);

            fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": formData.get("_token")
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    msgBox.innerHTML = `
                <div class="alert ${data.success ? 'alert-success' : 'alert-danger'}">
                    ${data.message}
                </div>
            `;
                })
                .catch(err => {
                    msgBox.innerHTML = `
                <div class="alert alert-danger">Something went wrong!</div>
            `;
                    console.error(err);
                });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".remove-cart-form").forEach(form => {
            form.addEventListener("submit", function(e) {
                e.preventDefault();

                let url = this.action;
                let id = this.dataset.id;

                fetch(url, {
                        method: "GET",
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            if (data.cart_count == 0) {
                                window.location.reload();
                                return;
                            }

                            document.querySelector(".cart-row-" + id).remove();
                            document.querySelector("#cart-count").textContent = data
                                .cart_count;

                            // Replace order summary HTML
                            document.querySelector(".order-summary-wrapper").innerHTML =
                                data.html;

                            document.querySelector("#header-cart-wrapper").innerHTML = data
                                .header_html;
                            document.querySelector("#mobile-cart-wrapper").innerHTML = data
                                .mobile_html;

                            let amountInput = document.querySelector("input[name=amount]");
                            if (amountInput && data.total) {
                                amountInput.value = data.total;
                            }


                        }
                    });

            });
        });
    });
</script>

@if ($errors->has('user_name_email') || $errors->has('password'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".sign-model-div").style.display = "block";

            document.querySelector(".div-login").style.display = "block";
            document.querySelector(".div-register").style.display = "none";

            document.getElementById("sign-form").classList.add("active-switch");
            document.getElementById("register-form").classList.remove("active-switch");
        });
    </script>
@endif
@if ($errors->has('email'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".sign-model-div").style.display = "block";

            document.querySelector(".div-login").style.display = "none";
            document.querySelector(".div-register").style.display = "block";

            document.getElementById("register-form").classList.add("active-switch");
            document.getElementById("sign-form").classList.remove("active-switch");
        });
    </script>
@endif

<script>
    $(document).ready(function() {

        // by default register form hide
        $(".div-register").hide();

        // 🔄 Toggle buttons
        $("#sign-form").click(function(e) {
            e.preventDefault();
            $(".div-login").show();
            $(".div-register").hide();
            $("#sign-form").addClass("active-switch");
            $("#register-form").removeClass("active-switch");
        });

        $("#register-form").click(function(e) {
            e.preventDefault();
            $(".div-register").show();
            $(".div-login").hide();
            $("#register-form").addClass("active-switch");
            $("#sign-form").removeClass("active-switch");
        });

        // ❌ Close popup
        $("#closeModel").click(function(e) {
            e.preventDefault();
            $(".sign-model-div").hide();
        });

        // 🔓 Open popup
        $(".signModel").click(function(e) {
            e.preventDefault();
            $(".sign-model-div").show();
        });

        // 🚨 Error handling (Laravel errors)
        @if ($errors->has('user_name_email') || $errors->has('password'))
            $(".sign-model-div").show();
            $(".div-login").show();
            $(".div-register").hide();
            $("#sign-form").addClass("active-switch");
            $("#register-form").removeClass("active-switch");
        @endif

        @if ($errors->has('email'))
            $(".sign-model-div").show();
            $(".div-login").hide();
            $(".div-register").show();
            $("#register-form").addClass("active-switch");
            $("#sign-form").removeClass("active-switch");
        @endif

        $('.hp-printer-menu').on('click', function(e) {
            e.preventDefault();
            $('.dropdown-menu-custom-div').toggle();
            $('.arrow-icon').toggleClass('fa-angle-down fa-angle-up');
        });
    });
</script>

<script>
    $("#reviewForm").on("submit", function(e) {
        e.preventDefault();

        let form = $(this);
        $.ajax({
            url: form.attr("action"),
            method: "POST",
            data: form.serialize(),
            success: function(response) {
                if (response.status === "success") {
                    $("#noReviewsMsg").remove();

                    $("#reviewsList").prepend(response.html);


                    form.trigger("reset");

                    $("#reviewInfo").text("Reviews (" + response.count + ")");
                }
            },
            error: function(xhr) {
                alert("Something went wrong!");
            }
        });
    });
</script>



</body>

</html>
