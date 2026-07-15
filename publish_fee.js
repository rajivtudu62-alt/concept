/* ==========================================
   Publish Fee JavaScript
========================================== */
alert("JS Loaded");
document.addEventListener("DOMContentLoaded", function () {

    const feeStructure = document.getElementById("fee_structure");
    const classBox = document.getElementById("class");
    const feeTypeBox = document.getElementById("fee_type");
    const amountBox = document.getElementById("amount");

    const startDate = document.getElementById("start_date");
    const dueDate = document.getElementById("due_date");

    const publishForm = document.getElementById("publishForm");
    const publishBtn = document.querySelector(".publish-btn");

    /* ==========================================
       Auto Fill
    ========================================== */

    feeStructure.addEventListener("change", function () {

        const option = this.options[this.selectedIndex];

        if (option.value === "") {

            classBox.value = "";
            feeTypeBox.value = "";
            amountBox.value = "";

            return;
        }

        classBox.value = option.dataset.class;
        feeTypeBox.value = option.dataset.feetype;
        amountBox.value = "₹ " + option.dataset.amount;

    });

    /* ==========================================
       Date Validation
    ========================================== */

    const today = new Date().toISOString().split("T")[0];

    startDate.min = today;
    dueDate.min = today;

    startDate.addEventListener("change", function () {

        dueDate.min = this.value;

    });

    /* ==========================================
       Form Validation
    ========================================== */

    publishForm.addEventListener("submit", function (e) {

        if (feeStructure.value === "") {

            alert("Please select Fee Structure.");

            feeStructure.focus();

            e.preventDefault();

            return;
        }

        if (startDate.value === "") {

            alert("Please select Start Date.");

            startDate.focus();

            e.preventDefault();

            return;
        }

        if (dueDate.value === "") {

            alert("Please select Due Date.");

            dueDate.focus();

            e.preventDefault();

            return;
        }

        if (dueDate.value < startDate.value) {

            alert("Due Date cannot be before Start Date.");

            dueDate.focus();

            e.preventDefault();

            return;
        }

        /* ==========================================
           Prevent Double Click
        ========================================== */

        setTimeout(function () {
    publishBtn.disabled = true;
    publishBtn.innerHTML =
        "<i class='fas fa-spinner fa-spin'></i> Publishing...";
}, 0);

    });

});