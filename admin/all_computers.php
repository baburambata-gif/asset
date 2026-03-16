<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get filter values
$unit_filter = isset($_GET['unit']) ? $_GET['unit'] : '';
$os_filter = isset($_GET['os']) ? $_GET['os'] : '';

// Build SQL query with filters
$sql = "SELECT c.*, d.OFFICE_UNICODE 
        FROM tblcomputer c 
        LEFT JOIN defoffice d ON c.unitcode = d.OFFCODE 
        WHERE 1=1";

if($unit_filter != '') {
    $sql .= " AND c.unitcode = " . intval($unit_filter);
}

if($os_filter != '') {
    $sql .= " AND c.os_edition = '" . mysqli_real_escape_string($conn, $os_filter) . "'";
}

$sql .= " ORDER BY c.id DESC";
$computers = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
    <div class="table-card mb-4">
        <div class="card-header">
            <h4><i class="fas fa-laptop me-2"></i>All Computers Report</h4>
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
            <input type="hidden" name="page" value="admin/all_computers">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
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
                <div class="col-md-4">
                    <label class="form-label fw-bold">OS:</label>
                    <select name="os" class="form-select">
                        <option value="">All</option>
                        <?php
                        $os_list = mysqli_query($conn, "SELECT DISTINCT os_edition FROM tblcomputer ORDER BY os_edition");
                        while($os = mysqli_fetch_assoc($os_list)):
                        ?>
                        <option value="<?php echo $os['os_edition']; ?>" <?php echo ($os_filter == $os['os_edition']) ? 'selected' : ''; ?>><?php echo $os['os_edition']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="index.php?page=admin/all_computers" class="btn btn-secondary w-100">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>

        <!-- Statistics -->
        <div class="alert alert-info mb-3">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Total Computers:</strong> <?php echo mysqli_num_rows($computers); ?>
        </div>

        <!-- Export -->
        <div class="mb-3">
            <button onclick="exportToExcel('allComputersTable')" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export
            </button>
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-print me-1"></i>Print
            </button>
        </div>

        <!-- Computers Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" id="allComputersTable">
                <thead class="table-dark">
                    <tr>
                        <th colspan="8" class="text-center py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-laptop me-2"></i>All Computers Data</span>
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
                        <th><i class="fas fa-desktop me-1"></i>Computer Name</th>
                        <th><i class="fas fa-network-wired me-1"></i>IP Address</th>
                        <th><i class="fas fa-windows me-1"></i>OS</th>
                        <th><i class="fas fa-memory me-1"></i>RAM</th>
                        <th><i class="fas fa-user me-1"></i>User Name</th>
                        <th><i class="fas fa-calendar me-1"></i>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($comp = mysqli_fetch_assoc($computers)): ?>
                    <tr>
                        <td><?php echo $comp['id']; ?></td>
                        <td><?php echo $comp['OFFICE_UNICODE'] ?? 'N/A'; ?></td>
                        <td><?php echo $comp['computername']; ?></td>
                        <td><?php echo $comp['ipv4']; ?></td>
                        <td><?php echo $comp['os_edition']; ?></td>
                        <td><?php echo $comp['device_memory']; ?> GB</td>
                        <td><?php echo $comp['computername']; ?></td>
                        <td><?php echo $comp['entereddatetime']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
