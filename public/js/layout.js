// Header scroll effect
window.addEventListener("scroll", function () {
    const header = document.getElementById("header");
    const backToTop = document.getElementById("backToTop");

    if (window.scrollY > 50) {
        header.classList.add("shadow-2xl");
    } else {
        header.classList.remove("shadow-2xl");
    }

    // Back to top button
    if (window.scrollY > 300) {
        backToTop.classList.remove("opacity-0", "invisible");
        backToTop.classList.add("opacity-100", "visible");
    } else {
        backToTop.classList.add("opacity-0", "invisible");
        backToTop.classList.remove("opacity-100", "visible");
    }
});

// Mobile menu toggle
function toggleMobileMenu() {
    const mobileMenu = document.getElementById("mobileMenu");
    const mobileOverlay = document.getElementById("mobileOverlay");
    const burgerBtn = document.getElementById("burgerBtn");

    mobileMenu.classList.toggle("active");
    mobileOverlay.classList.toggle("hidden");
    burgerBtn.classList.toggle("active");

    // Prevent body scroll when menu is open
    document.body.style.overflow = mobileMenu.classList.contains("active")
        ? "hidden"
        : "";
}

// Mobile dropdown toggle
function toggleMobileDropdown(id) {
    const dropdown = document.getElementById(id + "Dropdown");
    const chevron = document.getElementById(id + "Chevron");
    const isHidden = dropdown.classList.contains("hidden");

    // Close all dropdowns first
    document.querySelectorAll('[id$="Dropdown"]').forEach((dd) => {
        if (dd !== dropdown) {
            dd.classList.add("hidden");
        }
    });

    // Reset all chevrons
    document.querySelectorAll('[id$="Chevron"]').forEach((ch) => {
        if (ch !== chevron) {
            ch.classList.remove("rotate-180");
        }
    });

    // Toggle current dropdown
    if (isHidden) {
        dropdown.classList.remove("hidden");
        chevron.classList.add("rotate-180");
    } else {
        dropdown.classList.add("hidden");
        chevron.classList.remove("rotate-180");
    }
}

// Back to top functionality
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth",
    });
}

// Newsletter subscription
function subscribeNewsletter(event) {
    event.preventDefault();
    const email = event.target.querySelector('input[type="email"]').value;

    // Simulate API call
    setTimeout(() => {
        alert(
            "Cảm ơn bạn đã đăng ký! Chúng tôi sẽ gửi thông báo phim mới đến email của bạn."
        );
        event.target.reset();
    }, 500);
}

// Animated counter for stats
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 20);
}

// Initialize counters when in viewport
function initCounters() {
    const statNumbers = document.querySelectorAll("[data-count]");
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.count);
                animateCounter(entry.target, target);
                observer.unobserve(entry.target);
            }
        });
    });

    statNumbers.forEach((stat) => {
        observer.observe(stat);
    });
}

// Close dropdowns when clicking outside
document.addEventListener("click", function (e) {
    if (!e.target.closest(".relative")) {
        hideAutocomplete();
    }
});

// Keyboard shortcuts
document.addEventListener("keydown", function (e) {
    // Ctrl/Cmd + K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === "k") {
        e.preventDefault();
        document.getElementById("searchInput")?.focus();
    }

    // Escape to close mobile menu
    if (e.key === "Escape") {
        const mobileMenu = document.getElementById("mobileMenu");
        if (mobileMenu.classList.contains("active")) {
            toggleMobileMenu();
        }
    }
});

// Initialize everything when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    initCounters();

    // Add active class to current page nav link
    const currentPage = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll("nav a");

    navLinks.forEach((link) => {
        if (link.getAttribute("href") === currentPage) {
            link.classList.add("text-primary");
        }
    });
});

////live search
document.addEventListener("DOMContentLoaded", function () {
    const root = document.getElementById("searchInputRoot");
    const input = document.getElementById("searchInput");
    const box = document.getElementById("searchAutocomplete");

    if (!root || !input || !box) {
        console.warn("[live-search] missing elements", { root, input, box });
        return;
    }

    const LIVE_URL = root.dataset.liveUrl; // ví dụ: http://freefilm.test/tim-kiem/live
    const SEARCH_URL = root.dataset.searchBase; // ví dụ: http://freefilm.test/tim-kiem

    let timer = null;

    async function fetchSuggestions(q) {
        try {
            const res = await fetch(`${LIVE_URL}?q=${encodeURIComponent(q)}`, {
                headers: { Accept: "application/json" },
            });
            if (!res.ok) {
                console.warn("[live-search] fetch not ok", res.status);
                return [];
            }
            return await res.json();
        } catch (e) {
            console.error("[live-search] fetch error", e);
            return [];
        }
    }

    function hideBox() {
        box.classList.add("hidden");
        box.innerHTML = "";
    }

    function showBox(html) {
        box.innerHTML = html;
        box.classList.remove("hidden");
    }

    window.performSearch = function () {
        const q = (input.value || "").trim();
        if (!q) return hideBox();
        window.location.href = `${SEARCH_URL}/${encodeURIComponent(q)}`;
    };

    window.selectSearch = function (q) {
        window.location.href = `${SEARCH_URL}/${encodeURIComponent(q)}`;
    };

    input.addEventListener("input", () => {
        clearTimeout(timer);
        const q = (input.value || "").trim();

        if (!q) return hideBox();

        timer = setTimeout(async () => {
            const items = await fetchSuggestions(q);

            if (!items.length) {
                showBox(
                    `<div class="px-4 py-3 text-gray-400">Không tìm thấy kết quả cho "<b>${q.replace(
                        /</g,
                        "&lt;"
                    )}</b>"</div>`
                );
                return;
            }
            const DETAIL_URL = root.dataset.detailBase || "/chi-tiet";

            const html = items
                .map((it) => {
                    const url = it.slug
                        ? `${DETAIL_URL}/${encodeURIComponent(it.slug)}`
                        : `${SEARCH_URL}/${encodeURIComponent(
                              input.value.trim()
                          )}`; // fallback
                    return `
                    <a href="${url}"
                    class="flex items-center px-4 py-3 hover:bg-primary/10 cursor-pointer transition-all duration-300 border-b border-primary/10">
                    <div class="flex-1">
                        <div class="text-white line-clamp-1">${
                            it.name ?? "đang thiếu"
                        }</div>
                        <div class="text-xs text-gray-400">★ ${
                            it.vote_average ?? "đang thiếu"
                        } • ${it.year ?? "đang thiếu"}</div>
                    </div>
                    </a>
                `;
                })
                .join("");

            showBox(html);
        }, 250);
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            window.performSearch();
        }
    });

    // Ẩn box khi click ngoài vùng search
    document.addEventListener("click", (e) => {
        if (!root.contains(e.target)) hideBox();
    });
});
