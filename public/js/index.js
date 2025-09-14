// Initialize Swiper for Hero Slider
const heroSwiper = new Swiper(".hero-swiper", {
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    effect: "fade",
    fadeEffect: {
        crossFade: true,
    },
});

// Initialize Swiper for Top 10 Movies
const top10Swiper = new Swiper(".top10-swiper", {
    slidesPerView: 1.2,
    spaceBetween: 10,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        640: {
            slidesPerView: 2,
            spaceBetween: 10,
        },
        1024: {
            slidesPerView: 4,
            spaceBetween: 10,
        },
    },
});

// Initialize Swiper for Genre Movies
document.querySelectorAll(".genre-swiper").forEach((el) => {
    new Swiper(el, {
        slidesPerView: 1.5,
        spaceBetween: 10,
        navigation: {
            nextEl: el.querySelector(".swiper-button-next"),
            prevEl: el.querySelector(".swiper-button-prev"),
        },
        breakpoints: {
            640: {
                slidesPerView: 3,
                spaceBetween: 10,
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 10,
            },
            1024: {
                slidesPerView: 5,
                spaceBetween: 10,
            },
        },
    });
});

// Initialize Swiper for Cinema Movies
const cinemaSwiper = new Swiper(".cinema-swiper", {
    slidesPerView: 1,
    spaceBetween: 10,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        640: {
            slidesPerView: 2,
            spaceBetween: 10,
        },
        1024: {
            slidesPerView: 3,
            spaceBetween: 10,
        },
    },
});

// Like buttons
document.querySelectorAll(".like-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
        this.classList.toggle("text-accent");
        this.classList.toggle("text-gray-400");
    });
});

// Save buttons
document.querySelectorAll(".save-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
        this.classList.toggle("text-primary");
        this.classList.toggle("text-gray-400");
    });
});

// Newsletter subscription
document.querySelector(".widget button").addEventListener("click", function () {
    const email = this.previousElementSibling.value;
    if (email) {
        alert("Đăng ký thành công! Bạn sẽ nhận được thông báo về phim mới.");
        this.previousElementSibling.value = "";
    }
});
