document.querySelectorAll(".toggle-submenu").forEach((item) => {
    item.addEventListener("click", () => {
        document.querySelectorAll(".submenu").forEach((sub) => {
            if (sub !== item.nextElementSibling) {
                sub.style.display = "none";
            }
        });

        let submenu = item.nextElementSibling;
        submenu.style.display =
            submenu.style.display === "block" ? "none" : "block";
    });
});
