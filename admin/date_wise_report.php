<?php
include_once(dirname(__DIR__) . "/config.php");

// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get filter values from URL
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Build SQL query for date range
$sql = "SELECT 
    o.OFFCODE,
    o.OFFICE_UNICODE,
    o.OFFICENAME,
    COUNT(DISTINCT c.id) as computer_count,
    COUNT(DISTINCT r.id) as router_count,
    COUNT(DISTINCT d.devid) as device_count,
    (COUNT(DISTINCT c.id) + COUNT(DISTINCT r.id) + COUNT(DISTINCT d.devid)) as total_count
FROM defoffice o
LEFT JOIN tblcomputer c ON c.unitcode = o.OFFCODE AND c.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
LEFT JOIN tblrouter r ON r.unitcode = o.OFFCODE AND r.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
LEFT JOIN tblotherdevices d ON d.unitcode = o.OFFCODE AND d.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
GROUP BY o.OFFCODE, o.OFFICE_UNICODE, o.OFFICENAME
HAVING total_count > 0
ORDER BY total_count DESC";

$results = mysqli_query($conn, $sql);

// Get total counts
$total_sql = "SELECT 
    COUNT(DISTINCT c.id) as total_computers,
    COUNT(DISTINCT r.id) as total_routers,
    COUNT(DISTINCT d.devid) as total_devices
FROM tblcomputer c
LEFT JOIN tblrouter r ON 1=1
LEFT JOIN tblotherdevices d ON 1=1
WHERE c.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
OR r.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
OR d.entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'";

$total_result = mysqli_query($conn, $total_sql);
$totals = mysqli_fetch_assoc($total_result);

// Get date-wise daily counts
$daily_sql = "SELECT 
    DATE(entereddatetime) as entry_date,
    SUM(CASE WHEN table_name = 'computer' THEN 1 ELSE 0 END) as computers,
    SUM(CASE WHEN table_name = 'router' THEN 1 ELSE 0 END) as routers,
    SUM(CASE WHEN table_name = 'device' THEN 1 ELSE 0 END) as devices,
    COUNT(*) as total
FROM (
    SELECT entereddatetime, 'computer' as table_name FROM tblcomputer WHERE entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
    UNION ALL
    SELECT entereddatetime, 'router' as table_name FROM tblrouter WHERE entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
    UNION ALL
    SELECT entereddatetime, 'device' as table_name FROM tblotherdevices WHERE entereddatetime BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
) combined
GROUP BY DATE(entereddatetime)
ORDER BY entry_date DESC";

$daily_results = mysqli_query($conn, $daily_sql);
?>

<div class="container-fluid py-4">
    <div class="table-card mb-4">
        <div class="card-header">
            <h4><i class="fas fa-calendar-alt me-2"></i>Date-wise Report</h4>
            <div class="header-right">
                <div class="window-dots">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Date Filter Form -->
            <form method="get" class="mb-4">
                <input type="hidden" name="page" value="admin/date_wise_report">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Start Date:</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">End Date:</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="index.php?page=admin/date_wise_report" class="btn btn-secondary w-100">
                            <i class="fas fa-redo me-1"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-2">
                        <button type="button" onclick="exportToExcel('dateWiseTable')" class="btn btn-success w-100">
                            <i class="fas fa-file-excel me-1"></i> Export
                        </button>
                    </div>
                </div>
            </form>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-laptop text-primary"></i>
                        <h3><?php echo $totals['total_computers'] ?? 0; ?></h3>
                        <p class="mb-0 text-muted">Computers</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-wifi text-warning"></i>
                        <h3><?php echo $totals['total_routers'] ?? 0; ?></h3>
                        <p class="mb-0 text-muted">Routers</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-mobile-alt text-info"></i>
                        <h3><?php echo $totals['total_devices'] ?? 0; ?></h3>
                        <p class="mb-0 text-muted">Other Devices</p>
                    </div>
                </div>
            </div>

            <!-- Date-wise Summary -->
            <div class="table-card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Daily Summary (<?php echo date('d M Y', strtotime($start_date)); ?> to <?php echo date('d M Y', strtotime($end_date)); ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover datatable mb-0" id="dailyTable">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-calendar me-1"></i>Date</th>
                                    <th><i class="fas fa-laptop me-1"></i>Computers</th>
                                    <th><i class="fas fa-wifi me-1"></i>Routers</th>
                                    <th><i class="fas fa-mobile-alt me-1"></i>Devices</th>
                                    <th><i class="fas fa-total me-1"></i>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_computers = 0;
                                $total_routers = 0;
                                $total_devices = 0;
                                while($daily = mysqli_fetch_assoc($daily_results)): 
                                    $total_computers += $daily['computers'];
                                    $total_routers += $daily['routers'];
                                    $total_devices += $daily['devices'];
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($daily['entry_date'])); ?></td>
                                    <td><?php echo $daily['computers']; ?></td>
                                    <td><?php echo $daily['routers']; ?></td>
                                    <td><?php echo $daily['devices']; ?></td>
                                    <td><strong><?php echo $daily['total']; ?></strong></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot class="table-secondary">
                                <tr>
                                    <th>Total</th>
                                    <th><?php echo $total_computers; ?></th>
                                    <th><?php echo $total_routers; ?></th>
                                    <th><?php echo $total_devices; ?></th>
                                    <th><?php echo $total_computers + $total_routers + $total_devices; ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Unit-wise Details -->
            <div class="table-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-building me-2"></i>Unit-wise Details</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover datatable mb-0" id="dateWiseTable">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag me-1"></i>ID</th>
                                    <th><i class="fas fa-building me-1"></i>Office</th>
                                    <th><i class="fas fa-laptop me-1"></i>Computers</th>
                                    <th><i class="fas fa-wifi me-1"></i>Routers</th>
                                    <th><i class="fas fa-mobile-alt me-1"></i>Devices</th>
                                    <th><i class="fas fa-total me-1"></i>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($results)): ?>
                                <tr>
                                    <td><?php echo $row['OFFCODE']; ?></td>
                                    <td><?php echo $row['OFFICE_UNICODE']; ?> - <?php echo $row['OFFICENAME']; ?></td>
                                    <td><?php echo $row['computer_count']; ?></td>
                                    <td><?php echo $row['router_count']; ?></td>
                                    <td><?php echo $row['device_count']; ?></td>
                                    <td><strong><?php echo $row['total_count']; ?></strong></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
