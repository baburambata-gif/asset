<?php
ob_start();
include("config.php");


// $_SESSION['off_code_abhilekh']= 457;
?>
<!DOCTYPE html>
<html lang="ne">
  <head>
    <meta charset="UTF-8">
    <title>.:IT Assets Management System:.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="css/all.min.css">
    <!-- Chart.js -->
    <script src="js/chart.umd.min.js"></script>
    <!-- SheetJS for Excel Export -->
    <script src="js/xlsx.full.min.js"></script>
    <script>
    function exportToExcel(tableId) {
        try {
            var table = document.getElementById(tableId);
            if (!table) {
                alert('Table not found: ' + tableId);
                return;
            }
            
            var headers = [];
            var rows = [];
            
            // Try to get DataTable instance
            var dt = null;
            if ($.fn.dataTable && $.fn.DataTable.isDataTable(table)) {
                dt = $(table).DataTable();
            }
            
            if (dt) {
                // DataTable found - get all data
                // Save and change page length
                var originalLen = dt.page.len();
                dt.page.len(-1).draw(false);
            }
            
            // Get headers - get the last row of thead (skip title rows with colspan)
            var headerRows = $(table).find('thead tr');
            var lastHeaderRow = headerRows[headerRows.length - 1];
            $(lastHeaderRow).find('th').each(function() {
                headers.push($(this).text().trim());
            });
            
            // Get all rows
            $(table).find('tbody tr').each(function() {
                var row = [];
                $(this).find('td').each(function() {
                    row.push($(this).text().trim());
                });
                if (row.length > 0) rows.push(row);
            });
            
            if (dt) {
                // Restore page length
                dt.page.len(originalLen).draw(false);
            }
            
            if (headers.length === 0) {
                alert('No headers found');
                return;
            }
            
            if (rows.length === 0) {
                alert('No data found');
                return;
            }
            
            // Create workbook
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet([headers]);
            XLSX.utils.sheet_add_aoa(ws, rows, {origin: 1});
            XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
            
            var filename = tableId + "_export_" + new Date().toISOString().slice(0,10) + ".xlsx";
            XLSX.writeFile(wb, filename);
        } catch(e) {
            alert('Export error: ' + e.message);
            console.error(e);
        }
    }
    </script>
    
    <script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css">
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap5.min.js"></script>

    <style>
    :root {
        --primary-color: #0d6efd;
        --secondary-color: #6c757d;
        --success-color: #198754;
        --info-color: #0dcaf0;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --dark-color: #212529;
        --light-bg: #f8f9fa;
    }
    body {
        background: var(--light-bg);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .card {
        border: 1px solid rgba(0,0,0,0.125);
        border-radius: 0.375rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .table-card {
        background: white;
        border-radius: 0.375rem;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .stat-card {
        background: white;
        border-radius: 0.375rem;
        padding: 20px;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.125);
    }
    .stat-card i {
        font-size: 2rem;
        color: #0d6efd;
    }
    .stat-card h3 {
        font-size: 2rem;
        font-weight: 700;
        margin: 10px 0;
        color: #212529;
    }
    .user-info-bar {
        background: #e9ecef;
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
    }
    .user-info-bar .office-name {
        font-size: 1rem;
        font-weight: 600;
        color: #212529;
    }
    .user-info-bar .welcome-text {
        color: #6c757d;
    }
    /* Custom Table Styles */
    .table-card .custom-datatable {
        width: 100% !important;
    }
    .table-card table.dataTable thead th {
        background: white;
        color: #212529;
        padding: 14px 15px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid #dee2e6;
    }
    .table-card table.dataTable thead th:first-child {
        border-radius: 0;
    }
    .table-card table.dataTable thead th:last-child {
        border-radius: 0;
    }
    /* Override table-dark class for clean white look */
    .table-dark {
        background-color: white;
        color: #212529;
    }
    .table-dark th, .table-dark td {
        border-color: #dee2e6;
        color: #212529;
    }
    .table-dark thead th {
        background-color: white;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    .table-card table.dataTable tbody td {
        padding: 12px 15px;
        vertical-align: middle;
    }
    .table-card table.dataTable tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.1);
    }
    /* DataTables wrapper margin */
    .table-card .dataTables_wrapper {
        margin-top: 15px;
        margin-bottom: 15px;
    }
    /* Add margin to table inside table-card */
    .table-card table {
        margin-bottom: 15px;
    }
    /* Card header styles */
    .card-header {
        border-radius: 0.375rem 0.375rem 0 0 !important;
        border-bottom: 1px solid rgba(0,0,0,0.125);
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-header h4, .card-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #212529;
    }
    .card-header .header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    /* Window control dots */
    .window-dots {
        display: flex;
        gap: 6px;
    }
    .window-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        cursor: pointer;
        transition: transform 0.2s, opacity 0.2s;
    }
    .window-dot:hover {
        transform: scale(1.2);
        opacity: 0.8;
    }
    .dot-red { background: #ff5f57; }
    .dot-yellow { background: #febc2e; }
    .dot-green { background: #28c840; }
    /* Fullscreen card styles */
    .table-card.fullscreen-card {
        background: white;
        box-shadow: 0 0 50px rgba(0,0,0,0.5);
    }
    .table-card.fullscreen-card .card-header {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    /* Fullscreen table styles */
    .table-responsive.fullscreen-table {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        z-index: 9999;
        padding: 20px;
        overflow: auto;
    }
    .table-responsive.fullscreen-table .table {
        font-size: 14px;
    }
    .table-responsive.fullscreen-table .table th,
    .table-responsive.fullscreen-table .table td {
        padding: 8px;
    }
    /* Badge styles */
    .badge {
        padding: 6px 12px;
        font-weight: 500;
        border-radius: 6px;
    }
    /* Form control improvements */
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
    }
    /* Navbar improvements */
    .navbar {
        padding: 15px 0;
    }
    /* Navy navbar */
    .bg-navy {
        background: linear-gradient(90deg, #1a365d, #2c5282) !important;
    }
    .navbar-dark .navbar-nav .nav-link {
        color: rgba(255,255,255,0.9);
        font-weight: 500;
        transition: color 0.3s;
    }
    .navbar-dark .navbar-nav .nav-link:hover {
        color: #fff;
        background: rgba(255,255,255,0.1);
        border-radius: 5px;
    }
    .navbar-dark .navbar-nav .nav-link.active {
        color: #fff;
        background: rgba(255,255,255,0.15);
        border-radius: 5px;
    }
    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 8px;
    }
    .dropdown-item {
        padding: 10px 15px;
        transition: background 0.2s;
    }
    .dropdown-item:hover {
        background: #f0f4f8;
    }
    .dropdown-item i {
        width: 20px;
        text-align: center;
    }
    /* Page title */
    .page-title {
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid var(--primary-color);
        display: inline-block;
    }
    /* Action buttons */
    .btn-sm {
        border-radius: 6px;
        padding: 5px 10px;
    }
    /* Print styles */
    @media print {
        .no-print { display: none !important; }
        .card { box-shadow: none; border: 1px solid #ddd; }
    }
    </style>

<script>
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}
function doInsert(inp) {
        var v = inp.value;
        var l = v.length;
        var maxLen = 17 // Length of mac string including ':'
        if(l >= 2 && l < maxLen) {
                var v1;
                v1 = v;
                /* Removing all ':' to calculate get actaul text */
                while(!(v1.indexOf(":") < 0)) { // Better use RegEx
                        v1 = v1.replace(":", "")
                }
                /* Insert ':' after ever 2 chars */
                if(v1.length%2 == 0) {
                        inp.value = v + ":";
                }
        }

 }

function validateMac(inp){
        var v = inp.value;
        var l = v.length;
        var maxLen = 17
        var bt = document.getElementById('btnsave');
        if(l<17){
                bt.disabled = true;
                alert('Invalid Mac Address, Please Insert Mac Valid Mac.');
        }else{
                        bt.disabled = false;
        }
}

function validateIMEI(val){
        var v = val.value;
        var l = v.length;
        var maxLen = 15
        var bt = document.getElementById('btnsave');
        if(l<15){
                bt.disabled = true;
                alert('Invalid IMEI Number. Please enter 15 digit IMEI Code.');
        }else{
                        bt.disabled = false;
        }
}
function validateMobileNo(mobno){
        var v = mobno.value;
        var l = v.length;
        var maxLen = 10
        var bt = document.getElementById('btnsave');
        if(l<10){
                        bt.disabled = true;
                alert('Invalid Mobile Number. Please enter 10 digit Number.');

        }else{
                        bt.disabled = false;
        }
}

function validatePhoneNo(phoneno){
        var v = phoneno.value;
        var l = v.length;
        var maxLen = 9
        var bt = document.getElementById('btnsave');
        if(l<8 || l>9){
                        bt.disabled = true;
                alert('Invalid Phone Number. Please enter Phone Number with area code.');

        }else{
                        bt.disabled = false;
        }
}



function checkEmail(str)
{
    var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    if(!re.test(str))
    alert("Please enter a valid email address");
}

function enableother(val){
 var id=val.name;
 var element=document.getElementById(id);
 //alert(val.value);
 if(val.value=='Other'){
   element.style.display='block';
   element.focus();
 }else{
    element.style.display='none';
    element.value=val.value;
 }
}
</script>

   </head>
   <body>

   <!-- Navbar -->
   <?php include("navbar.php"); ?>

   <!-- Main Content Container -->
   <div class="container py-4">
