<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get all offices
$sql = "SELECT * FROM defoffice ORDER BY OFFICE_UNICODE ASC";
$offices = mysqli_query($conn, $sql);

$selected_unit = isset($_GET['unit']) ? (int)$_GET['unit'] : 0;
$unit_data = null;

if($selected_unit > 0){
    // Get unit details
    $sql = "SELECT * FROM tblunitdetail WHERE unitcode = $selected_unit";
    $unit_detail = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    
    // Get office name
    $sql = "SELECT OFFICE_UNICODE, OFFICENAME FROM defoffice WHERE OFFCODE = $selected_unit";
    $office_info = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    
    // Get device counts
    $sql = "SELECT COUNT(*) as total FROM tblcomputer WHERE unitcode = $selected_unit";
    $comp_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    
    $sql = "SELECT COUNT(*) as total FROM tblrouter WHERE unitcode = $selected_unit";
    $router_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    
    $sql = "SELECT COUNT(*) as total FROM tblotherdevices WHERE unitcode = $selected_unit";
    $other_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];
    
    // Get district name
    if($unit_detail){
        $sql = "SELECT distname FROM defdistrict WHERE districtid = {$unit_detail['unitdistrict']}";
        $district = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    }
}
?>

<div class="container-fluid py-4">
    <!-- Unit Selector -->
    <div class="table-card mb-4">
        <div class="card-header">
            <h4><i class="fas fa-chart-bar me-2"></i>Unit-wise Report</h4>
            <div class="header-right">
                <div class="window-dots">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="get">
                <input type="hidden" name="page" value="admin/unit_report">
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Select Unit:</label>
                        <select name="unit" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Select Office --</option>
                            <?php while($office = mysqli_fetch_assoc($offices)): ?>
                            <option value="<?php echo $office['OFFCODE']; ?>" <?php echo ($selected_unit == $office['OFFCODE']) ? 'selected' : ''; ?>>
                                <?php echo $office['OFFICENAME']; ?> (<?php echo $office['OFFICE_UNICODE']; ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-1"></i>Print / Save as PDF
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if($selected_unit > 0 && $office_info): ?>
    
    <!-- Unit Summary -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h3 class="mb-1"><?php echo $office_info['OFFICENAME']; ?></h3>
                    <p class="text-muted mb-0"><?php echo $office_info['OFFICE_UNICODE']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card computers">
                <i class="fas fa-laptop"></i>
                <h3><?php echo $comp_count; ?></h3>
                <p class="mb-0">Computers</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card routers">
                <i class="fas fa-wifi"></i>
                <h3><?php echo $router_count; ?></h3>
                <p class="mb-0">Routers</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card devices">
                <i class="fas fa-mobile-alt"></i>
                <h3><?php echo $other_count; ?></h3>
                <p class="mb-0">Other Devices</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card offices">
                <i class="fas fa-calculator"></i>
                <h3><?php echo $comp_count + $router_count + $other_count; ?></h3>
                <p class="mb-0">Total Devices</p>
            </div>
        </div>
    </div>

    <!-- Unit Details -->
    <?php if($unit_detail): ?>
    <div class="table-card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Unit Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>District:</strong> <?php echo $district['distname'] ?? 'N/A'; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Address:</strong> <?php echo $unit_detail['unit_address']; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Email:</strong> <?php echo $unit_detail['emailid']; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Phone:</strong> <?php echo $unit_detail['phoneno']; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Focal Officer:</strong> <?php echo $unit_detail['focalofficer']; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Mobile No.:</strong> <?php echo $unit_detail['mobileno']; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Device Details Tables -->
    <?php if($selected_unit > 0): ?>
    
    <!-- Computers Table -->
    <?php
    $comp_sql = "SELECT * FROM tblcomputer WHERE unitcode = $selected_unit ORDER BY id DESC";
    $computers = mysqli_query($conn, $comp_sql);
    ?>
    <div class="table-card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-laptop me-2"></i>Computers (<?php echo mysqli_num_rows($computers); ?>)</h5>
            <button type="button" class="btn btn-light btn-sm" onclick="exportToExcel('computers_table')">
                <i class="fas fa-file-excel me-1"></i>Export to Excel
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable" id="computers_table">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-desktop me-1"></i>Computer Name</th>
                            <th><i class="fas fa-network-wired me-1"></i>IP Address</th>
                            <th><i class="fas fa-windows me-1"></i>OS</th>
                            <th><i class="fas fa-microchip me-1"></i>Processor</th>
                            <th><i class="fas fa-memory me-1"></i>RAM</th>
                            <th><i class="fas fa-user me-1"></i>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($comp = mysqli_fetch_assoc($computers)): ?>
                        <tr>
                            <td><?php echo $comp['id']; ?></td>
                            <td><?php echo $comp['computername']; ?></td>
                            <td><?php echo $comp['ipv4']; ?></td>
                            <td><?php echo $comp['os_edition']; ?></td>
                            <td><?php echo $comp['processor']; ?></td>
                            <td><?php echo $comp['device_memory']; ?> GB</td>
                            <td><?php echo $comp['device_owner']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Routers Table -->
    <?php
    $router_sql = "SELECT * FROM tblrouter WHERE unitcode = $selected_unit ORDER BY id DESC";
    $routers = mysqli_query($conn, $router_sql);
    ?>
    <div class="table-card mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-wifi me-2"></i>Routers (<?php echo mysqli_num_rows($routers); ?>)</h5>
            <button type="button" class="btn btn-light btn-sm" onclick="exportToExcel('routers_table')">
                <i class="fas fa-file-excel me-1"></i>Export to Excel
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable" id="routers_table">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-tags me-1"></i>Device Type</th>
                            <th><i class="fas fa-network-wired me-1"></i>IP Address</th>
                            <th><i class="fas fa-ethernet me-1"></i>MAC Address</th>
                            <th><i class="fas fa-globe me-1"></i>ISP</th>
                            <th><i class="fas fa-map-marker-alt me-1"></i>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($router = mysqli_fetch_assoc($routers)): ?>
                        <tr>
                            <td><?php echo $router['id']; ?></td>
                            <td><?php echo $router['device_type']; ?></td>
                            <td><?php echo $router['router_ipv4']; ?></td>
                            <td><?php echo $router['router_mac']; ?></td>
                            <td><?php echo $router['isp']; ?></td>
                            <td><?php echo $router['device_location']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Other Devices Table -->
    <?php
    $other_sql = "SELECT * FROM tblotherdevices WHERE unitcode = $selected_unit ORDER BY devid DESC";
    $other_devices = mysqli_query($conn, $other_sql);
    ?>
    <div class="table-card mb-4">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-mobile-alt me-2"></i>Other Devices (<?php echo mysqli_num_rows($other_devices); ?>)</h5>
            <button type="button" class="btn btn-light btn-sm" onclick="exportToExcel('other_devices_table')">
                <i class="fas fa-file-excel me-1"></i>Export to Excel
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable" id="other_devices_table">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-mobile-alt me-1"></i>Device Type</th>
                            <th><i class="fas fa-industry me-1"></i>Company</th>
                            <th><i class="fas fa-tag me-1"></i>Model</th>
                            <th><i class="fas fa-barcode me-1"></i>IMEI</th>
                            <th><i class="fas fa-phone me-1"></i>Mobile No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($device = mysqli_fetch_assoc($other_devices)): ?>
                        <tr>
                            <td><?php echo $device['devid']; ?></td>
                            <td><?php echo $device['devtype']; ?></td>
                            <td><?php echo $device['devcompname']; ?></td>
                            <td><?php echo $device['devmodelno']; ?></td>
                            <td><?php echo $device['devimei1']; ?></td>
                            <td><?php echo $device['devmobno1']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php endif; ?>

    <?php elseif($selected_unit > 0): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        No data found for the selected unit.
    </div>
    <?php endif; ?>
</div>
