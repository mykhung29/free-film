let currentView = "grid";
let currentPage = 1;
let totalPages = 8;
let isSearchMode = false;

// Mobile Filter Toggle
function toggleMobileFilter() {
    const sidebar = document.getElementById("filterSidebar");
    const overlay = document.getElementById("filterOverlay");

    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
}

// View Toggle
function toggleView(view) {
    currentView = view;
    const gridBtn = document.getElementById("gridViewBtn");
    const listBtn = document.getElementById("listViewBtn");
    const moviesGrid = document.getElementById("moviesGrid");

    if (view === "grid") {
        gridBtn.classList.add("active");
        listBtn.classList.remove("active");
        moviesGrid.classList.remove("list-view");
        moviesGrid.className =
            "grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6";
    } else {
        listBtn.classList.add("active");
        gridBtn.classList.remove("active");
        moviesGrid.classList.add("list-view");
        moviesGrid.className = "space-y-4 list-view";
    }
}
