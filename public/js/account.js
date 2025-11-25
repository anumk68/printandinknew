const fileInput = document.getElementById("profile-picture");
const form = document.getElementById("profile-form");

document
    .getElementById("change-profile-picture-btn")
    .addEventListener("click", function () {
        fileInput.click();
    });

fileInput.addEventListener("change", function () {
    if (fileInput.files.length > 0) {
        form.submit();
    }
});

