<?php
/**
 * add_fee.php
 * -----------------------------------------------------------------
 * Concept Academy ERP  |  Fee Structure — Add
 * -----------------------------------------------------------------
 * Lets an admin define one or more fee rows (Particular / Amount /
 * Fine / Start Date / Due Date / Status) for a chosen Class + Session,
 * then saves them all at once through save_fee.php via fetch().
 * -----------------------------------------------------------------
 */

declare(strict_types=1);

// Shared option sources — also emitted to JS further down so the
// dynamically-added rows use the exact same lists as the server.
$feeTypes = [
    'Admission Fee', 'Tuition Fee', 'Computer Fee', 'Library Fee',
    'Exam Fee', 'Sports Fee', 'Hostel Fee', 'Transport Fee',
];
$classes  = ['6', '7', '8', '9', '10', '11', '12'];
$sessions = ['2025-26', '2026-27', '2027-28'];

function opts(array $items, string $prefix = ''): string
{
    $html = '';
    foreach ($items as $item) {
        $label = $prefix !== '' ? $prefix . ' ' . $item : $item;
        $html .= '<option value="' . htmlspecialchars($item, ENT_QUOTES) . '">'
               . htmlspecialchars($label, ENT_QUOTES) . '</option>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Fee Structure | Concept Academy ERP</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<!-- Flatpickr (lightweight bootstrap-friendly date picker) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
:root{
    --ca-navy:      #14203D;
    --ca-navy-2:    #1B3358;
    --ca-teal:      #0F9B8E;
    --ca-teal-dark: #0C7F74;
    --ca-amber:     #F5A623;
    --ca-red:       #E5484D;
    --ca-bg:        #F4F7FB;
    --ca-card:      #FFFFFF;
    --ca-border:    #E4E9F2;
    --ca-text:      #1F2937;
    --ca-muted:     #7A8699;
    --radius-lg: 16px;
    --radius-md: 12px;
    --radius-sm: 9px;
}

*{ box-sizing:border-box; }

body{
    background: var(--ca-bg);
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--ca-text);
    min-height:100vh;
}

/* ---------- Topbar ---------- */
.ca-topbar{
    background: linear-gradient(135deg, var(--ca-navy) 0%, var(--ca-navy-2) 100%);
    color:#fff;
    padding: 18px 28px;
    box-shadow: 0 6px 18px rgba(20,32,61,0.18);
}
.ca-brand{
    font-family:'Poppins', sans-serif;
    font-weight:700;
    font-size:1.25rem;
    letter-spacing:.2px;
    display:flex;
    align-items:center;
    gap:12px;
}
.ca-brand .logo-badge{
    width:40px; height:40px;
    background: rgba(255,255,255,0.12);
    border:1px solid rgba(255,255,255,0.25);
    border-radius: 11px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.05rem;
    color: var(--ca-amber);
}
.ca-crumb{
    font-size:.82rem;
    color: rgba(255,255,255,0.65);
    margin-top:2px;
    font-family:'Inter',sans-serif;
}
.ca-crumb i{ font-size:.65rem; margin:0 6px; }

/* ---------- Page wrapper ---------- */
.ca-wrap{
    max-width: 1240px;
    margin: 0 auto;
    padding: 28px 20px 70px;
}

.ca-page-title{
    font-family:'Poppins',sans-serif;
    font-weight:600;
    font-size:1.35rem;
    color: var(--ca-navy);
    margin-bottom:2px;
}
.ca-page-sub{
    color: var(--ca-muted);
    font-size:.9rem;
    margin-bottom: 22px;
}

/* ---------- Cards ---------- */
.ca-card{
    background: var(--ca-card);
    border: 1px solid var(--ca-border);
    border-radius: var(--radius-lg);
    box-shadow: 0 8px 26px rgba(20,32,61,0.06);
    padding: 26px;
    margin-bottom: 24px;
}
.ca-card-head{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom: 20px;
}
.ca-card-head .icon-box{
    width:36px; height:36px;
    border-radius:10px;
    background: rgba(15,155,142,0.1);
    color: var(--ca-teal-dark);
    display:flex; align-items:center; justify-content:center;
    font-size:.95rem;
}
.ca-card-head h2{
    font-family:'Poppins',sans-serif;
    font-size:1.05rem;
    font-weight:600;
    margin:0;
    color: var(--ca-navy);
}
.ca-card-head span{
    display:block;
    font-size:.78rem;
    color: var(--ca-muted);
    font-weight:400;
    margin-top:1px;
}

/* ---------- Form controls ---------- */
.form-label{
    font-size:.8rem;
    font-weight:600;
    color: var(--ca-navy-2);
    margin-bottom:6px;
    text-transform:uppercase;
    letter-spacing:.4px;
}
.form-select, .form-control{
    border-radius: var(--radius-sm);
    border:1.5px solid var(--ca-border);
    padding: 10px 14px;
    font-size:.92rem;
    background-color:#FBFCFE;
    transition: all .15s ease;
}
.form-select:focus, .form-control:focus{
    border-color: var(--ca-teal);
    box-shadow: 0 0 0 3.5px rgba(15,155,142,0.14);
    background-color:#fff;
}
.form-control::placeholder{ color:#B3BCCC; }

/* ---------- Buttons ---------- */
.btn{ border-radius: var(--radius-sm); font-weight:600; font-size:.88rem; }
.btn-ca-primary{
    background: var(--ca-teal);
    border-color: var(--ca-teal);
    color:#fff;
}
.btn-ca-primary:hover{ background: var(--ca-teal-dark); border-color: var(--ca-teal-dark); color:#fff; }
.btn-ca-navy{
    background: var(--ca-navy-2);
    border-color: var(--ca-navy-2);
    color:#fff;
}
.btn-ca-navy:hover{ background: var(--ca-navy); border-color: var(--ca-navy); color:#fff; }
.btn-outline-ca{
    border: 1.5px solid var(--ca-border);
    color: var(--ca-navy-2);
    background:#fff;
}
.btn-outline-ca:hover{ background: var(--ca-bg); color: var(--ca-navy); }
.btn-add-row{
    width: 34px; height:34px;
    padding:0;
    border-radius:9px;
    background: rgba(15,155,142,0.12);
    color: var(--ca-teal-dark);
    border: 1px solid rgba(15,155,142,0.25);
}
.btn-add-row:hover{ background: var(--ca-teal); color:#fff; }
.btn-del-row{
    width: 34px; height:34px;
    padding:0;
    border-radius:9px;
    background: rgba(229,72,77,0.1);
    color: var(--ca-red);
    border: 1px solid rgba(229,72,77,0.22);
}
.btn-del-row:hover{ background: var(--ca-red); color:#fff; }

/* ---------- Table ---------- */
.ca-table-wrap{
    border: 1px solid var(--ca-border);
    border-radius: var(--radius-md);
    overflow: hidden;
}
table.ca-table{
    margin-bottom:0;
    min-width: 900px;
}
table.ca-table thead th{
    background: #F7F9FC;
    color: var(--ca-navy-2);
    font-size:.74rem;
    text-transform: uppercase;
    letter-spacing:.5px;
    font-weight:700;
    border-bottom: 1.5px solid var(--ca-border);
    padding: 13px 12px;
    white-space: nowrap;
}
table.ca-table tbody td{
    padding: 10px 12px;
    vertical-align: middle;
    border-bottom: 1px solid var(--ca-border);
}
table.ca-table tbody tr:last-child td{ border-bottom:none; }
table.ca-table tbody tr:hover{ background: #FAFBFD; }
.sno-badge{
    display:inline-flex;
    align-items:center; justify-content:center;
    width:26px; height:26px;
    background: var(--ca-navy-2);
    color:#fff;
    border-radius:8px;
    font-size:.78rem;
    font-weight:700;
}
.row-amount, .row-fine{ min-width:100px; }
.row-date{ min-width:145px; }
.row-particular{ min-width:170px; }
.row-status{ min-width:120px; }

/* ---------- Summary ribbon ---------- */
.ca-summary{
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    align-items:center;
    justify-content:space-between;
    background: linear-gradient(135deg, var(--ca-navy) 0%, var(--ca-navy-2) 100%);
    color:#fff;
    border-radius: var(--radius-md);
    padding: 16px 22px;
    margin-top: 18px;
}
.ca-summary .stat{ text-align:left; }
.ca-summary .stat .label{
    font-size:.7rem;
    text-transform:uppercase;
    letter-spacing:.5px;
    color: rgba(255,255,255,0.6);
    font-weight:600;
}
.ca-summary .stat .value{
    font-family:'Poppins',sans-serif;
    font-size:1.15rem;
    font-weight:700;
}
.ca-summary .stat.total .value{ color: var(--ca-amber); }
.ca-summary-divider{
    width:1px; height:32px;
    background: rgba(255,255,255,0.15);
}

/* ---------- Status badges inside select (visual cue) ---------- */
select.status-active{ color: var(--ca-teal-dark); font-weight:600; }
select.status-inactive{ color: var(--ca-red); font-weight:600; }

/* ---------- Footer actions ---------- */
.ca-actions{
    display:flex;
    justify-content:flex-end;
    gap:12px;
    margin-top: 22px;
}
.ca-actions .btn{ padding: 10px 26px; }

/* ---------- Responsive: card-style table on small screens ---------- */
@media (max-width: 767.98px){
    .ca-topbar{ padding:16px 18px; }
    .ca-wrap{ padding: 20px 12px 60px; }
    .ca-card{ padding:18px; border-radius: var(--radius-md); }
    .ca-summary{ flex-direction:column; align-items:stretch; text-align:center; }
    .ca-summary-divider{ display:none; }
    .ca-actions{ flex-direction:column-reverse; }
    .ca-actions .btn{ width:100%; }
}

@media (max-width: 991.98px){
    table.ca-table{ min-width: 820px; }
}
</style>
</head>
<body>

<!-- ================= Topbar ================= -->
<header class="ca-topbar">
    <div class="ca-wrap d-flex justify-content-between align-items-center py-0" style="padding-top:0;padding-bottom:0;">
        <div class="ca-brand">
            <div class="logo-badge"><i class="fa-solid fa-graduation-cap"></i></div>
            <div>
                Concept Academy
                <div class="ca-crumb">Fee Management <i class="fa-solid fa-angle-right"></i> Add Fee Structure</div>
            </div>
        </div>
        <div class="d-none d-md-flex align-items-center gap-2 text-white-50">
            <i class="fa-regular fa-calendar"></i>
            <span style="font-size:.85rem;"><?php echo date('d M Y'); ?></span>
        </div>
    </div>
</header>

<main class="ca-wrap">

    <div class="ca-page-title">Add Fee Structure</div>
    <div class="ca-page-sub">Define fee particulars for a class and session, then save them all in one go.</div>

    <!-- ================= Top Section: Class / Session / Fee Type ================= -->
    <section class="ca-card">
        <div class="ca-card-head">
            <div class="icon-box"><i class="fa-solid fa-sliders"></i></div>
            <div>
                <h2>Batch Details</h2>
                <span>Choose the class and session this fee structure applies to</span>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select class="form-select" id="topClass" required>
                    <option value="" selected disabled>Select Class</option>
                    <?php echo opts($classes, 'Class'); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Session <span class="text-danger">*</span></label>
                <select class="form-select" id="topSession" required>
                    <option value="" selected disabled>Select Session</option>
                    <?php echo opts($sessions); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fee Type (quick add)</label>
                <div class="input-group">
                    <select class="form-select" id="topFeeType">
                        <option value="" selected disabled>Select Fee Type</option>
                        <?php echo opts($feeTypes); ?>
                    </select>
                    <button class="btn btn-ca-primary" type="button" id="quickAddBtn" title="Add a row with this fee type">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= Fee Rows Table ================= -->
    <section class="ca-card">
        <div class="ca-card-head">
            <div class="icon-box"><i class="fa-solid fa-table-list"></i></div>
            <div>
                <h2>Fee Particulars</h2>
                <span>Add every fee head that applies to the selected class &amp; session</span>
            </div>
        </div>

        <div class="ca-table-wrap table-responsive">
            <table class="table ca-table align-middle" id="feeTable">
                <thead>
                    <tr>
                        <th style="width:52px;">S.No</th>
                        <th class="row-particular">Particular</th>
                        <th class="row-amount">Amount (₹)</th>
                        <th class="row-fine">Fine (₹)</th>
                        <th class="row-date">Start Date</th>
                        <th class="row-date">Due Date</th>
                        <th class="row-status">Status</th>
                        <th style="width:100px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="feeTableBody">
                    <!-- rows injected by JS -->
                </tbody>
            </table>
        </div>

        <!-- Live summary ribbon -->
        <div class="ca-summary">
            <div class="stat">
                <div class="label">Total Rows</div>
                <div class="value" id="statRows">0</div>
            </div>
            <div class="ca-summary-divider d-none d-md-block"></div>
            <div class="stat">
                <div class="label">Total Amount</div>
                <div class="value" id="statAmount">₹0</div>
            </div>
            <div class="ca-summary-divider d-none d-md-block"></div>
            <div class="stat">
                <div class="label">Total Fine</div>
                <div class="value" id="statFine">₹0</div>
            </div>
            <div class="ca-summary-divider d-none d-md-block"></div>
            <div class="stat total">
                <div class="label">Grand Total</div>
                <div class="value" id="statGrand">₹0</div>
            </div>
        </div>
    </section>

    <!-- ================= Footer Actions ================= -->
    <div class="ca-actions">
        <button type="button" class="btn btn-outline-ca" id="resetBtn">
            <i class="fa-solid fa-rotate-left me-1"></i> Reset
        </button>
        <button type="button" class="btn btn-ca-navy" id="saveBtn">
            <i class="fa-solid fa-floppy-disk me-1"></i> Save Fee Structure
        </button>
    </div>

</main>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Flatpickr -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    'use strict';

    // Data shared from PHP so dynamic rows always match server-side whitelists.
    const FEE_TYPES = <?php echo json_encode($feeTypes); ?>;

    const tbody       = document.getElementById('feeTableBody');
    const topClass    = document.getElementById('topClass');
    const topSession  = document.getElementById('topSession');
    const topFeeType  = document.getElementById('topFeeType');

    let rowSeq = 0; // unique incrementing id for each row, independent of visual S.No

    /** Builds the <option> list for a Particular select. */
    function feeTypeOptions(selected) {
        return '<option value="" disabled' + (selected ? '' : ' selected') + '>Select</option>' +
            FEE_TYPES.map(function (ft) {
                const sel = ft === selected ? ' selected' : '';
                return '<option value="' + ft + '"' + sel + '>' + ft + '</option>';
            }).join('');
    }

    /** Creates and returns a new <tr> for the fee table. */
    function buildRow(prefill) {
        prefill = prefill || {};
        rowSeq += 1;
        const tr = document.createElement('tr');
        tr.dataset.rowId = rowSeq;

        tr.innerHTML =
            '<td><span class="sno-badge sno">' + 0 + '</span></td>' +
            '<td>' +
                '<select class="form-select form-select-sm particular-input" required>' +
                    feeTypeOptions(prefill.feeType) +
                '</select>' +
            '</td>' +
            '<td>' +
                '<input type="number" min="0" step="0.01" class="form-control form-control-sm amount-input" placeholder="0.00" required>' +
            '</td>' +
            '<td>' +
                '<input type="number" min="0" step="0.01" class="form-control form-control-sm fine-input" placeholder="0.00" value="0">' +
            '</td>' +
            '<td>' +
                '<input type="text" class="form-control form-control-sm start-date-input" placeholder="dd-mm-yyyy" autocomplete="off" required>' +
            '</td>' +
            '<td>' +
                '<input type="text" class="form-control form-control-sm due-date-input" placeholder="dd-mm-yyyy" autocomplete="off" required>' +
            '</td>' +
            '<td>' +
                '<select class="form-select form-select-sm status-input status-active">' +
                    '<option value="Active" selected>Active</option>' +
                    '<option value="Inactive">Inactive</option>' +
                '</select>' +
            '</td>' +
            '<td class="text-center">' +
                '<button type="button" class="btn btn-add-row me-1" title="Add row"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="btn btn-del-row" title="Remove row"><i class="fa-solid fa-trash"></i></button>' +
            '</td>';

        return tr;
    }

    /** Appends a new row, optionally pre-filled, then refreshes helpers. */
    function addRow(prefill) {
        const tr = buildRow(prefill);
        tbody.appendChild(tr);
        initDatePickers(tr);
        renumber();
        updateSummary();
        return tr;
    }

    /** Removes a row (keeps at least one row in the table). */
    function removeRow(tr) {
        if (tbody.querySelectorAll('tr').length <= 1) {
            Swal.fire({
                icon: 'info',
                title: 'At least one row is required',
                text: 'Clear its fields instead of deleting the last remaining row.',
                confirmButtonColor: '#1B3358'
            });
            return;
        }
        Swal.fire({
            icon: 'warning',
            title: 'Remove this fee row?',
            text: 'This row will be removed from the list.',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it',
            confirmButtonColor: '#E5484D',
            cancelButtonColor: '#7A8699'
        }).then(function (result) {
            if (result.isConfirmed) {
                tr.remove();
                renumber();
                updateSummary();
            }
        });
    }

    /** Refreshes the visible S.No badges after add/remove. */
    function renumber() {
        tbody.querySelectorAll('tr').forEach(function (tr, idx) {
            tr.querySelector('.sno').textContent = idx + 1;
        });
    }

    /** Initializes the Flatpickr date pickers on a given row. */
    function initDatePickers(tr) {
        const startInput = tr.querySelector('.start-date-input');
        const dueInput    = tr.querySelector('.due-date-input');

        const startFp = flatpickr(startInput, {
            dateFormat: 'd-m-Y',
            altInput: false,
            onChange: function () {
                dueFp.set('minDate', startInput.value ? startFp.selectedDates[0] : null);
            }
        });
        const dueFp = flatpickr(dueInput, {
            dateFormat: 'd-m-Y',
            altInput: false
        });
    }

    /** Converts dd-mm-yyyy -> yyyy-mm-dd for backend submission. */
    function toIsoDate(ddmmyyyy) {
        const parts = ddmmyyyy.split('-');
        if (parts.length !== 3) return '';
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }

    /** Recomputes and renders the live totals ribbon. */
    function updateSummary() {
        const rows = tbody.querySelectorAll('tr');
        let totalAmount = 0;
        let totalFine = 0;

        rows.forEach(function (tr) {
            totalAmount += parseFloat(tr.querySelector('.amount-input').value) || 0;
            totalFine   += parseFloat(tr.querySelector('.fine-input').value) || 0;
        });

        document.getElementById('statRows').textContent = rows.length;
        document.getElementById('statAmount').textContent = '₹' + totalAmount.toFixed(2);
        document.getElementById('statFine').textContent   = '₹' + totalFine.toFixed(2);
        document.getElementById('statGrand').textContent  = '₹' + (totalAmount + totalFine).toFixed(2);
    }

    // ---- Event delegation for dynamic rows -----------------------------------
    tbody.addEventListener('click', function (e) {
        const addBtn = e.target.closest('.btn-add-row');
        const delBtn = e.target.closest('.btn-del-row');

        if (addBtn) {
            addRow();
        } else if (delBtn) {
            removeRow(delBtn.closest('tr'));
        }
    });

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('amount-input') || e.target.classList.contains('fine-input')) {
            updateSummary();
        }
    });

    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('status-input')) {
            e.target.classList.toggle('status-active', e.target.value === 'Active');
            e.target.classList.toggle('status-inactive', e.target.value === 'Inactive');
        }
    });

    // ---- Quick add from top Fee Type dropdown --------------------------------
    document.getElementById('quickAddBtn').addEventListener('click', function () {
        const val = topFeeType.value;
        if (!val) {
            Swal.fire({
                icon: 'info',
                title: 'Pick a fee type first',
                text: 'Select a fee type above, then click + to add it as a row.',
                confirmButtonColor: '#1B3358'
            });
            return;
        }
        addRow({ feeType: val });
    });

    // ---- Reset ----------------------------------------------------------------
    document.getElementById('resetBtn').addEventListener('click', function () {
        Swal.fire({
            icon: 'warning',
            title: 'Reset the form?',
            text: 'All rows and selections will be cleared.',
            showCancelButton: true,
            confirmButtonText: 'Yes, reset',
            confirmButtonColor: '#E5484D',
            cancelButtonColor: '#7A8699'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            topClass.value = '';
            topSession.value = '';
            topFeeType.value = '';
            tbody.innerHTML = '';
            addRow();
        });
    });

    // ---- Save -------------------------------------------------------------------
    document.getElementById('saveBtn').addEventListener('click', function () {
        const classVal   = topClass.value;
        const sessionVal = topSession.value;

        if (!classVal || !sessionVal) {
            Swal.fire({
                icon: 'warning',
                title: 'Missing batch details',
                text: 'Please select both Class and Session before saving.',
                confirmButtonColor: '#1B3358'
            });
            return;
        }

        const rows = [];
        let invalid = false;

        tbody.querySelectorAll('tr').forEach(function (tr, idx) {
            if (invalid) return;

            const feeType   = tr.querySelector('.particular-input').value;
            const amount    = tr.querySelector('.amount-input').value;
            const fine      = tr.querySelector('.fine-input').value || '0';
            const startDate = tr.querySelector('.start-date-input').value;
            const dueDate   = tr.querySelector('.due-date-input').value;
            const status    = tr.querySelector('.status-input').value;

            if (!feeType || !amount || !startDate || !dueDate) {
                invalid = true;
                Swal.fire({
                    icon: 'error',
                    title: 'Incomplete row',
                    text: 'Row ' + (idx + 1) + ' is missing required fields (Particular, Amount, Start Date, Due Date).',
                    confirmButtonColor: '#1B3358'
                });
                return;
            }

            rows.push({
                fee_type: feeType,
                amount: amount,
                fine: fine,
                start_date: toIsoDate(startDate),
                due_date: toIsoDate(dueDate),
                status: status
            });
        });

        if (invalid) return;

        Swal.fire({
            icon: 'question',
            title: 'Save fee structure?',
            html: 'You are about to save <b>' + rows.length + '</b> fee row(s) for Class <b>' + classVal + '</b>, Session <b>' + sessionVal + '</b>.',
            showCancelButton: true,
            confirmButtonText: 'Yes, save it',
            confirmButtonColor: '#0F9B8E',
            cancelButtonColor: '#7A8699'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: 'Saving...',
                allowOutsideClick: false,
                didOpen: function () { Swal.showLoading(); }
            });

            fetch('save_fee.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ class: classVal, session: sessionVal, rows: rows })
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (result.ok && result.data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: result.data.message,
                        confirmButtonColor: '#0F9B8E'
                    }).then(function () {
                        tbody.innerHTML = '';
                        addRow();
                        updateSummary();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Could not save',
                        text: result.data.message || 'Please check the form and try again.',
                        confirmButtonColor: '#1B3358'
                    });
                }
            })
            .catch(function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Network error',
                    text: 'Could not reach the server. Please check your connection and try again.',
                    confirmButtonColor: '#1B3358'
                });
            });
        });
    });

    // ---- Init: start with one empty row ----------------------------------------
    addRow();
})();
</script>
</body>
</html>