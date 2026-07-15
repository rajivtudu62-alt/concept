// ======================================
// STUDENT LIST JS
// Concept Academy
// ======================================

document.addEventListener("DOMContentLoaded", function () {

    // ==============================
    // Live Search
    // ==============================
    const searchInput = document.getElementById("searchInput");
    const table = document.getElementById("studentTable");

    if (searchInput && table) {

        const rows = table.querySelectorAll("tbody tr");

        searchInput.addEventListener("keyup", function () {

            let value = this.value.toLowerCase().trim();

            rows.forEach(function (row) {

                let text = row.innerText.toLowerCase();

                if (text.indexOf(value) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }

            });

        });

    }


    // ==============================
    // ESC Key Clear Search
    // ==============================
    if (searchInput) {

        searchInput.addEventListener("keydown", function (e) {

            if (e.key === "Escape") {

                this.value = "";

                const rows = table.querySelectorAll("tbody tr");

                rows.forEach(function (row) {

                    row.style.display = "";

                });

            }

        });

    }


    // ==============================
    // Auto Focus Search
    // ==============================
    if (searchInput) {

        searchInput.focus();

    }


    // ==============================
    // Delete Confirmation
    // ==============================
    const deleteButtons = document.querySelectorAll('a[href*="delete_student.php"]');

    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function (e) {

            let confirmDelete = confirm(
                "Are you sure?\n\nThis student record will be deleted permanently."
            );

            if (!confirmDelete) {

                e.preventDefault();

            }

        });

    });


    // ==============================
    // Smooth Fade Animation
    // ==============================
    const rows = document.querySelectorAll("#studentTable tbody tr");

    rows.forEach(function (row, index) {

        row.style.opacity = "0";
        row.style.transform = "translateY(20px)";
        row.style.transition = ".4s ease";

        setTimeout(function () {

            row.style.opacity = "1";
            row.style.transform = "translateY(0)";

        }, index * 80);

    });


    // ==============================
    // Scroll To Top Button
    // ==============================
    let topBtn = document.createElement("button");

    topBtn.innerHTML = "↑";

    topBtn.id = "scrollTopBtn";

    document.body.appendChild(topBtn);

    topBtn.style.position = "fixed";
    topBtn.style.bottom = "25px";
    topBtn.style.right = "25px";
    topBtn.style.width = "50px";
    topBtn.style.height = "50px";
    topBtn.style.border = "none";
    topBtn.style.borderRadius = "50%";
    topBtn.style.background = "#0d6efd";
    topBtn.style.color = "#fff";
    topBtn.style.fontSize = "22px";
    topBtn.style.cursor = "pointer";
    topBtn.style.display = "none";
    topBtn.style.boxShadow = "0 5px 15px rgba(0,0,0,.25)";
    topBtn.style.zIndex = "999";

    window.addEventListener("scroll", function () {

        if (window.scrollY > 300) {

            topBtn.style.display = "block";

        } else {

            topBtn.style.display = "none";

        }

    });

    topBtn.addEventListener("click", function () {

        window.scrollTo({

            top: 0,
            behavior: "smooth"

        });

    });


    // ==============================
    // Table Row Hover Effect
    // ==============================
    rows.forEach(function (row) {

        row.addEventListener("mouseenter", function () {

            this.style.transition = ".3s";
            this.style.transform = "scale(1.01)";

        });

        row.addEventListener("mouseleave", function () {

            this.style.transform = "scale(1)";

        });

    });


    // ==============================
    // Mobile Touch Effect
    // ==============================
    if ('ontouchstart' in window) {

        rows.forEach(function (row) {

            row.addEventListener("touchstart", function () {

                this.style.background = "#f5f9ff";

            });

            row.addEventListener("touchend", function () {

                setTimeout(() => {

                    this.style.background = "";

                }, 200);

            });

        });

    }

});