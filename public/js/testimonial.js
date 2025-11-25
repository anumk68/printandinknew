const track = document.querySelector(".testimonial-track");
const slides = document.querySelectorAll(".testimonial-track > div");
const prevBtn = document.querySelector(".prev-btn");
const nextBtn = document.querySelector(".next-btn");

let index = 0;

function updateSlider() {
    const slideWidth = slides[0].offsetWidth;
    track.style.transform = `translateX(-${index * slideWidth}px)`;
}

nextBtn.addEventListener("click", () => {
    if (index < slides.length - 1) {
        index++;
        updateSlider();
    }
});

prevBtn.addEventListener("click", () => {
    if (index > 0) {
        index--;
        updateSlider();
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector(".blog-slider");
    const slides = document.querySelectorAll(".blog-slide");
    const prevBtn = document.querySelector(".blog-prev");
    const nextBtn = document.querySelector(".blog-next");

    let currentIndex = 0;
    let perView = getPerView();

    function getPerView() {
        if (window.innerWidth <= 576) return 1;
        if (window.innerWidth <= 992) return 2;
        return 4;
    }

    function updateSlider() {
        let slideWidth = slides[0].offsetWidth;
        slider.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
    }

    nextBtn.addEventListener("click", () => {
        if (currentIndex < slides.length - perView) {
            currentIndex++;
            updateSlider();
        }
    });

    prevBtn.addEventListener("click", () => {
        if (currentIndex > 0) {
            currentIndex--;
            updateSlider();
        }
    });

    window.addEventListener("resize", () => {
        perView = getPerView();
        currentIndex = 0;
        updateSlider();
    });
});
