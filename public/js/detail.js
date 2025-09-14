// Tab functionality
function initTabs() {
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    tabBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const targetTab = btn.getAttribute("data-tab");

            // Remove active class from all tabs and contents
            tabBtns.forEach((b) => {
                b.classList.remove("border-primary", "text-primary");
                b.classList.add("border-transparent", "text-gray-400");
            });
            tabContents.forEach((content) => {
                content.classList.remove("active");
            });

            // Add active class to clicked tab and corresponding content
            btn.classList.add("border-primary", "text-primary");
            btn.classList.remove("border-transparent", "text-gray-400");
            document.getElementById(targetTab).classList.add("active");
        });
    });
}

// Description toggle functionality
function toggleDescription() {
    const description = document.getElementById("description");
    const fullDescription = document.getElementById("fullDescription");
    const toggleBtn = document.getElementById("toggleBtn");

    if (fullDescription.classList.contains("hidden")) {
        fullDescription.classList.remove("hidden");
        description.classList.add("hidden");
        toggleBtn.innerHTML = 'Thu gọn <i class="ml-1 fas fa-chevron-up"></i>';
    } else {
        fullDescription.classList.add("hidden");
        description.classList.remove("hidden");
        toggleBtn.innerHTML =
            'Xem thêm <i class="ml-1 fas fa-chevron-down"></i>';
    }
}

// Like button functionality
function toggleLike(btn) {
    const icon = btn.querySelector("i");
    if (icon.classList.contains("fas")) {
        icon.classList.remove("fas");
        icon.classList.add("far");
        btn.classList.remove("bg-accent");
        btn.classList.add("bg-gray-700");
    } else {
        icon.classList.remove("far");
        icon.classList.add("fas");
        btn.classList.remove("bg-gray-700");
        btn.classList.add("bg-accent");
    }
}

// Rating stars functionality
function initRatingStars() {
    const stars = document.querySelectorAll(".rating-star");
    let currentRating = 0;

    stars.forEach((star, index) => {
        star.addEventListener("click", () => {
            currentRating = index + 1;
            updateStars();
        });

        star.addEventListener("mouseenter", () => {
            highlightStars(index + 1);
        });
    });

    const ratingContainer = document.querySelector(".rating-stars");
    if (ratingContainer) {
        ratingContainer.addEventListener("mouseleave", () => {
            updateStars();
        });
    }

    function highlightStars(rating) {
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove("text-gray-400");
                star.classList.add("text-primary");
            } else {
                star.classList.remove("text-primary");
                star.classList.add("text-gray-400");
            }
        });
    }

    function updateStars() {
        highlightStars(currentRating);
    }
}

// Modal functionality
function openModal(imageSrc) {
    const modal = document.getElementById("imageModal");
    const modalImage = document.getElementById("modalImage");
    modalImage.src = imageSrc;
    modal.classList.add("active");
}

function closeModal() {
    const modal = document.getElementById("imageModal");
    modal.classList.remove("active");
}

// Close modal when clicking outside
document.getElementById("imageModal").addEventListener("click", (e) => {
    if (e.target === e.currentTarget) {
        closeModal();
    }
});

// Initialize all functionality when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    initTabs();
    initRatingStars();
});

// Like buttons for movie cards
document.querySelectorAll(".like-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
        this.classList.toggle("text-accent");
        this.classList.toggle("text-gray-400");
    });
});

// Save buttons for movie cards
document.querySelectorAll(".save-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
        this.classList.toggle("text-primary");
        this.classList.toggle("text-gray-400");
    });
});
