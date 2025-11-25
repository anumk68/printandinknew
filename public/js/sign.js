$(document).ready(function () {
    // $(".div-register").hide();

    // $("#sign-form").click(function (e) {
    //     e.preventDefault();
    //     $(".div-login").show();
    //     $(".div-register").hide();
    //     $("#sign-form").addClass("active-switch");
    //     $("#register-form").removeClass("active-switch");
    // });

    // $("#register-form").click(function (e) {
    //     e.preventDefault();
    //     $(".div-register").show();
    //     $(".div-login").hide();
    //     $("#register-form").addClass("active-switch");
    //     $("#sign-form").removeClass("active-switch");
    // });

    // $("#closeModel").click(function (e) {
    //     e.preventDefault();
    //     $(".sign-model-div").hide();
    // });

    // $(".signModel").click(function (e) {
    //     e.preventDefault();
    //     $(".sign-model-div").show();
    // });

    // toggle password hide/show
    $(".toggle-eye").on("click", function () {
        let input = $($(this).data("target"));
        let icon = $(this).find("i");

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    $("#reviewInfo").on("click", function (e) {
        e.preventDefault();
        $("#div_reviews_info").show();
        $("#div_additional_info").hide();
        $("#div_genaral_info").hide();
        $("#reviewInfo").addClass("active-switch");
        $("#additionInfo").removeClass("active-switch");
        $("#generalInfo").removeClass("active-switch");
    });

    $("#additionInfo").on("click", function (e) {
        e.preventDefault();
        $("#div_reviews_info").hide();
        $("#div_additional_info").show();
        $("#div_genaral_info").hide();
        $("#reviewInfo").removeClass("active-switch");
        $("#additionInfo").addClass("active-switch");
        $("#generalInfo").removeClass("active-switch");
    });

    $("#generalInfo").on("click", function (e) {
        e.preventDefault();
        $("#div_reviews_info").hide();
        $("#div_additional_info").hide();
        $("#div_genaral_info").show();
        $("#reviewInfo").removeClass("active-switch");
        $("#additionInfo").removeClass("active-switch");
        $("#generalInfo").addClass("active-switch");
    });

    // wishlist functionality

    //search form
    // $('.search-bar-container').hide();
    $("#searchToggle").on("click", function (e) {
        e.preventDefault();
        $("#searchBar").toggleClass("show");
    });

    $(".menuToggle").on("click", function () {
        $("#mobileMenu").toggleClass("show");
    });

    $("#closeToggle").on("click", function () {
        $("#mobileMenu").toggleClass("show");
    });

    // Tabs Switch
    $("#menu-tab").click(function (e) {
        e.preventDefault();
        $(this).addClass("active");
        $("#best-tab").removeClass("active");
        $("#menu-products").removeClass("d-none");
        $("#best-products").addClass("d-none");
    });

    $("#best-tab").click(function (e) {
        e.preventDefault();
        $(this).addClass("active");
        $("#menu-tab").removeClass("active");
        $("#best-products").removeClass("d-none");
        $("#menu-products").addClass("d-none");
    });

    // Submenu Toggle (Accordion)
    $(".toggle-submenu").click(function (e) {
        e.preventDefault();
        var submenu = $(this).next(".submenu");

        // Close other submenus
        $(".submenu").not(submenu).slideUp().addClass("d-none");

        // Toggle clicked submenu
        submenu.slideToggle().toggleClass("d-none");
    });

    const $filterToggle = $(".filterToggle");
    const $filterSidebar = $(".filter-sidebar");
    const $closeFilter = $(".close-filter");
    const $overlay = $(".overlay");

    // Open filter sidebar
    $filterToggle.on("click", function () {
        $filterSidebar.addClass("active");
        $overlay.addClass("active");
    });

    // Close filter sidebar
    $closeFilter.on("click", function () {
        $filterSidebar.removeClass("active");
        $overlay.removeClass("active");
    });

    // Close when clicking outside
    $overlay.on("click", function () {
        $filterSidebar.removeClass("active");
        $overlay.removeClass("active");
    });

    $("#year").text(new Date().getFullYear());

    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $("#backToTop").fadeIn();
        } else {
            $("#backToTop").fadeOut();
        }
    });

    $("#backToTop").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 600);
    });
});

$(document).ready(function () {
    $("#basic-details").on("click", function (e) {
        e.preventDefault();
        $("#basic-acc").show();
        $("#pass-acc").hide();
        $("#basic-details").addClass("active-details");
        $("#password-details").removeClass("active-details");
    });

    $("#password-details").on("click", function (e) {
        e.preventDefault();
        $("#basic-acc").hide();
        $("#pass-acc").show();
        $("#basic-details").removeClass("active-details");
        $("#password-details").addClass("active-details");
    });
});

$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $(".box-shadow-add-inner").addClass("fixed-header");
        } else {
            $(".box-shadow-add-inner").removeClass("fixed-header");
        }
    });

    $("#togglePassword").on("click", function () {
        let passwordInput = $("#password");
        let toggleIcon = $("#togglePasswordIcon");

        if (passwordInput.attr("type") === "password") {
            passwordInput.attr("type", "text");
            toggleIcon.removeClass("fa-eye-slash").addClass("fa-eye");
        } else {
            passwordInput.attr("type", "password");
            toggleIcon.removeClass("fa-eye").addClass("fa-eye-slash");
        }
    });
});

