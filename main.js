/* ============================
   MAIN.JS — SeniorConnect UI Script
   ============================ */

/* ----------------------------
   Sidebar Toggle
----------------------------- */
const sidebarToggle = document.querySelector("#sidebarToggle");
const sidebar = document.querySelector(".sidebar");

if (sidebarToggle) {
    sidebarToggle.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
    });
}

/* ----------------------------
   Highlight Active Navigation
----------------------------- */
const navLinks = document.querySelectorAll(".nav-item");

navLinks.forEach((link) => {
    if (link.href === window.location.href) {
        link.classList.add("active");
    }
});

/* ----------------------------
   Dark / Light Mode Toggle
----------------------------- */
const themeToggle = document.querySelector("#themeToggle");

if (themeToggle) {
    themeToggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");

        // save preference
        const mode = document.body.classList.contains("dark-mode")
            ? "dark"
            : "light";
        localStorage.setItem("theme", mode);
    });

    // load saved preference
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    }
}

/* ----------------------------
   Dropdowns
----------------------------- */
document.addEventListener("click", (e) => {
    if (e.target.matches(".dropdown-btn")) {
        const dropdown = e.target.nextElementSibling;
        dropdown.classList.toggle("show");
    } else {
        document.querySelectorAll(".dropdown-menu").forEach((menu) => {
            menu.classList.remove("show");
        });
    }
});

/* ----------------------------
   Modal Handler
----------------------------- */
function openModal(id) {
    document.getElementById(id).classList.add("show-modal");
}

function closeModal(id) {
    document.getElementById(id).classList.remove("show-modal");
}

document.querySelectorAll(".modal-close").forEach((btn) => {
    btn.addEventListener("click", () => {
        btn.closest(".modal").classList.remove("show-modal");
    });
});

/* ----------------------------
   Page Fade-in Animation
----------------------------- */
window.addEventListener("DOMContentLoaded", () => {
    document.body.classList.add("fade-in");
});

/* ----------------------------
   Simple AJAX Loader (Optional)
----------------------------- */
function loadContent(url, container) {
    fetch(url)
        .then((res) => res.text())
        .then((data) => {
            document.querySelector(container).innerHTML = data;
        });
}

/* ----------------------------
   Dashboard Charts (Optional)
   Requires: Chart.js
----------------------------- */
if (document.getElementById("chartBar")) {
    const ctx1 = document.getElementById("chartBar").getContext("2d");
    new Chart(ctx1, {
        type: "bar",
        data: {
            labels: ["Mon", "Tue", "Wed", "Thu", "Fri"],
            datasets: [
                {
                    label: "Activity",
                    data: [12, 19, 7, 15, 10],
                },
            ],
        },
    });
}

if (document.getElementById("chartLine")) {
    const ctx2 = document.getElementById("chartLine").getContext("2d");
    new Chart(ctx2, {
        type: "line",
        data: {
            labels: ["Mon", "Tue", "Wed", "Thu", "Fri"],
            datasets: [
                {
                    label: "Mood Level",
                    data: [3, 5, 2, 4, 5],
                },
            ],
        },
    });
}

/* ----------------------------
   Form Validation (Reusable)
----------------------------- */
function validateRequired(inputs) {
    let valid = true;

    inputs.forEach((id) => {
        const field = document.getElementById(id);
        if (!field.value.trim()) {
            field.classList.add("input-error");
            valid = false;
        } else {
            field.classList.remove("input-error");
        }
    });

    return valid;
}

/* ----------------------------
   Toast Notification
----------------------------- */
function showToast(message, type = "success") {
    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    toast.textContent = message;

    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add("show"), 10);
    setTimeout(() => toast.classList.remove("show"), 3000);
    setTimeout(() => toast.remove(), 3500);
}

document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");
    const searchResults = document.getElementById("searchResults");

    searchInput.addEventListener("keyup", () => {
        let query = searchInput.value.trim();

        if (query.length === 0) {
            searchResults.style.display = "none";
            return;
        }

        fetch(`search.php?q=${query}`)
            .then(response => response.json())
            .then(data => {
                searchResults.innerHTML = "";

                if (data.length === 0) {
                    searchResults.style.display = "none";
                    return;
                }

                data.forEach(item => {
                    let div = document.createElement("a");
                    div.href = `product.php?id=${item.id}`;
                    div.textContent = item.name;
                    searchResults.appendChild(div);
                });

                searchResults.style.display = "block";
            });
    });

    // Hide results when clicking outside
    document.addEventListener("click", function(e) {
        if (!searchResults.contains(e.target) && e.target !== searchInput) {
            searchResults.style.display = "none";
        }
    });
});
