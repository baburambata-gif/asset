<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get filter values
$unit_filter = isset($_GET['unit']) ? $_GET['unit'] : '';
$device_type_filter = isset($_GET['device_type']) ? $_GET['device_type'] : '';
$isp_filter = isset($_GET['isp']) ? $_GET['isp'] : '';

// Build SQL query with filters
$sql = "SELECT r.*, d.OFFICE_UNICODE 
        FROM tblrouter r 
        LEFT JOIN defoffice d ON r.unitcode = d.OFFCODE 
        WHERE 1=1";

if($unit_filter != '') {
    $sql .= " AND r.unitcode = " . intval($unit_filter);
}

if($device_type_filter != '') {
    $sql .= " AND r.device_type = '" . mysqli_real_escape_string($conn, $device_type_filter) . "'";
}

if($isp_filter != '') {
    $sql .= " AND r.isp = '" . mysqli_real_escape_string($conn, $isp_filter) . "'";
}

$sql .= " ORDER BY r.id DESC";
$routers = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-wifi me-2"></i>All Routers Report</h4>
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
            <input type="hidden" name="page" value="admin/all_routers">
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
                    <select name="device_type" class="form-select">
                        <option value="">All Types</option>
                        <?php
                        $device_types = mysqli_query($conn, "SELECT DISTINCT device_type FROM tblrouter ORDER BY device_type");
                        while($dt = mysqli_fetch_assoc($device_types)):
                        ?>
                        <option value="<?php echo $dt['device_type']; ?>" <?php echo ($device_type_filter == $dt['device_type']) ? 'selected' : ''; ?>><?php echo $dt['device_type']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">ISP:</label>
                    <select name="isp" class="form-select">
                        <option value="">All ISPs</option>
                        <?php
                        $isps = mysqli_query($conn, "SELECT DISTINCT isp FROM tblrouter ORDER BY isp");
                        while($isp = mysqli_fetch_assoc($isps)):
                        ?>
                        <option value="<?php echo $isp['isp']; ?>" <?php echo ($isp_filter == $isp['isp']) ? 'selected' : ''; ?>><?php echo $isp['isp']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="index.php?page=admin/all_routers" class="btn btn-secondary w-100">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                </div>
                <div class="col-md-1">
                    <button type="button" onclick="exportToExcel('allRoutersTable')" class="btn btn-success w-100">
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
            <strong>Total Routers:</strong> <?php echo mysqli_num_rows($routers); ?>
        </div>

        <!-- Routers Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" id="allRoutersTable">
                <thead class="table-dark">
                    <tr>
                        <th colspan="8" class="text-center py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-wifi me-2"></i>All Routers Data</span>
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
                        <th><i class="fas fa-map-marker-alt me-1"></i>Device Location</th>
                        <th><i class="fas fa-tags me-1"></i>Device Type</th>
                        <th><i class="fas fa-network-wired me-1"></i>IP Address</th>
                        <th><i class="fas fa-ethernet me-1"></i>MAC Address</th>
                        <th><i class="fas fa-globe me-1"></i>ISP</th>
                        <th><i class="fas fa-calendar me-1"></i>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($router = mysqli_fetch_assoc($routers)): ?>
                    <tr>
                        <td><?php echo $router['id']; ?></td>
                        <td><?php echo $router['OFFICE_UNICODE'] ?? 'N/A'; ?></td>
                        <td><?php echo $router['device_location']; ?></td>
                        <td><?php echo $router['device_type']; ?></td>
                        <td><?php echo $router['router_ipv4']; ?></td>
                        <td><?php echo $router['router_mac']; ?></td>
                        <td><?php echo $router['isp']; ?></td>
                        <td><?php echo $router['entereddatetime'] ?? ''; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
