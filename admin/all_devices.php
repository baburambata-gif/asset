<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get filter values
$unit_filter = isset($_GET['unit']) ? $_GET['unit'] : '';
$devtype_filter = isset($_GET['devtype']) ? $_GET['devtype'] : '';
$company_filter = isset($_GET['company']) ? $_GET['company'] : '';

// Build SQL query with filters
$sql = "SELECT o.*, d.OFFICE_UNICODE 
        FROM tblotherdevices o 
        LEFT JOIN defoffice d ON o.unitcode = d.OFFCODE 
        WHERE 1=1";

if($unit_filter != '') {
    $sql .= " AND o.unitcode = " . intval($unit_filter);
}

if($devtype_filter != '') {
    $sql .= " AND o.devtype = '" . mysqli_real_escape_string($conn, $devtype_filter) . "'";
}

if($company_filter != '') {
    $sql .= " AND o.devcompname = '" . mysqli_real_escape_string($conn, $company_filter) . "'";
}

$sql .= " ORDER BY o.devid DESC";
$devices = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-mobile-alt me-2"></i>All Other Devices Report</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="get" class="mb-4">
            <input type="hidden" name="page" value="admin/all_devices">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Unit:</label>
                    <select name="unit" class="form-select">
                        <option value="">All Units</option>
                        <?php
                        $units = mysqli_query($conn, "SELECT OFFCODE, OFFICE_UNICODE FROM defoffice ORDER BY OFFICE_UNICODE");
                        while($u = mysqli_fetch_assoc($units)):
                        ?>
                        <option value="<?php echo $u['OFFCODE']; ?>" <?php echo ($unit_filter == $u['OFFCODE']) ? 'selected' : ''; ?>><?php echo $u['OFFICE_UNICODE']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Device Type:</label>
                    <select name="devtype" class="form-select">
                        <option value="">All Types</option>
                        <?php
                        $devtypes = mysqli_query($conn, "SELECT DISTINCT devtype FROM tblotherdevices ORDER BY devtype");
                        while($dt = mysqli_fetch_assoc($devtypes)):
                        ?>
                        <option value="<?php echo $dt['devtype']; ?>" <?php echo ($devtype_filter == $dt['devtype']) ? 'selected' : ''; ?>><?php echo $dt['devtype']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Company:</label>
                    <select name="company" class="form-select">
                        <option value="">All Companies</option>
                        <?php
                        $companies = mysqli_query($conn, "SELECT DISTINCT devcompname FROM tblotherdevices ORDER BY devcompname");
                        while($comp = mysqli_fetch_assoc($companies)):
                        ?>
                        <option value="<?php echo $comp['devcompname']; ?>" <?php echo ($company_filter == $comp['devcompname']) ? 'selected' : ''; ?>><?php echo $comp['devcompname']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="index.php?page=admin/all_devices" class="btn btn-secondary w-100">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                </div>
                <div class="col-md-1">
                    <button type="button" onclick="exportToExcel('allDevicesTable')" class="btn btn-success w-100">
                        <i class="fas fa-file-excel me-1"></i>Export
                    </button>
                </div>
                <div class="col-md-1">
                    <button type="button" onclick="window.print()" class="btn btn-outline-primary w-100">
                        <i class="fas fa-print me-1"></i>Print
                    </button>
                </div>
            </div>
        </form>

        <!-- Statistics -->
        <div class="alert alert-info mb-3">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Total Devices:</strong> <?php echo mysqli_num_rows($devices); ?>
        </div>

        <!-- Devices Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" id="allDevicesTable">
                <thead class="table-dark">
                    <tr>
                        <th colspan="8" class="text-center py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-mobile-alt me-2"></i>All Other Devices Data</span>
                                <div class="window-dots">
                                    <span class="window-dot dot-red" onclick="$(this).closest('.table-responsive').fadeOut(300);"></span>
                                    <span class="window-dot dot-yellow" onclick="$(this).closest('.table-responsive').find('table').toggleClass('collapse');"></span>
                                    <span class="window-dot dot-green" onclick="$(this).closest('.table-responsive').toggleClass('fullscreen-table');"></span>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-building me-1"></i>Unit</th>
                        <th><i class="fas fa-mobile-alt me-1"></i>Device Type</th>
                        <th><i class="fas fa-industry me-1"></i>Company</th>
                        <th><i class="fas fa-tag me-1"></i>Model</th>
                        <th><i class="fas fa-barcode me-1"></i>IMEI</th>
                        <th><i class="fas fa-phone me-1"></i>Mobile No.</th>
                        <th><i class="fas fa-calendar me-1"></i>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($device = mysqli_fetch_assoc($devices)): ?>
                    <tr>
                        <td><?php echo $device['devid']; ?></td>
                        <td><?php echo $device['OFFICE_UNICODE'] ?? 'N/A'; ?></td>
                        <td><?php echo $device['devtype']; ?></td>
                        <td><?php echo $device['devcompname']; ?></td>
                        <td><?php echo $device['devmodelno']; ?></td>
                        <td><?php echo $device['devimei1']; ?></td>
                        <td><?php echo $device['devmobno1']; ?></td>
                        <td><?php echo $device['entereddatetime'] ?? ''; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
