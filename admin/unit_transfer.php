<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get message from URL parameter
$message = isset($_GET['message']) ? $_GET['message'] : '';
$message_type = isset($_GET['type']) ? $_GET['type'] : '';

// Handle transfer form submission
if(isset($_POST['transfer']) && $_POST['transfer'] == '1'){
    $source_unit = (int)$_POST['source_unit'];
    $dest_unit = (int)$_POST['dest_unit'];
    
    if($source_unit > 0 && $dest_unit > 0 && $source_unit != $dest_unit){
        // Check if destination unit already has devices
        $comp_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblcomputer WHERE unitcode = $dest_unit"))['total'];
        $router_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblrouter WHERE unitcode = $dest_unit"))['total'];
        $other_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblotherdevices WHERE unitcode = $dest_unit"))['total'];
        
        if($comp_count > 0 || $router_count > 0 || $other_count > 0){
            $message = "Cannot transfer: Destination unit already has devices ($comp_count computers, $router_count routers, $other_count other devices). Please remove all devices from destination unit first.";
            $message_type = "danger";
        } else {
            // Start transfer
            $transfer_count = 0;
            $errors = array();
            
            // Transfer computers
            $computers = mysqli_query($conn, "SELECT * FROM tblcomputer WHERE unitcode = $source_unit");
            while($comp = mysqli_fetch_assoc($computers)){
                $sql = "INSERT INTO tblcomputer (
                    unitcode, computer_type, department, device_owner, os_edition, 
                    processor, device_memory, systemtype, computername, domain_workgroup,
                    activation_status, mac, ipv4, connection_type, services, antivirus,
                    office_package, internet_browser, other_software, remarks, entereddatetime
                ) VALUES (
                    '$dest_unit', '{$comp['computer_type']}', '{$comp['department']}', 
                    '{$comp['device_owner']}', '{$comp['os_edition']}', '{$comp['processor']}',
                    '{$comp['device_memory']}', '{$comp['systemtype']}', '{$comp['computername']}',
                    '{$comp['domain_workgroup']}', '{$comp['activation_status']}', '{$comp['mac']}',
                    '{$comp['ipv4']}', '{$comp['connection_type']}', '{$comp['services']}',
                    '{$comp['antivirus']}', '{$comp['office_package']}', '{$comp['internet_browser']}',
                    '{$comp['other_software']}', '{$comp['remarks']}', NOW()
                )";
                if(mysqli_query($conn, $sql)){
                    $transfer_count++;
                } else {
                    $errors[] = "Error transferring computer: " . mysqli_error($conn);
                }
            }
            
            // Transfer routers
            $routers = mysqli_query($conn, "SELECT * FROM tblrouter WHERE unitcode = $source_unit");
            while($router = mysqli_fetch_assoc($routers)){
                $sql = "INSERT INTO tblrouter (
                    unitcode, device_location, device_owner, device_type, media_type, isp, 
                    router_mac, router_ipv4, remarks, entereddatetime
                ) VALUES (
                    '$dest_unit', '{$router['device_location']}', '{$router['device_owner']}', 
                    '{$router['device_type']}', '{$router['media_type']}', '{$router['isp']}',
                    '{$router['router_mac']}', '{$router['router_ipv4']}', '{$router['remarks']}', NOW()
                )";
                if(!mysqli_query($conn, $sql)){
                    $errors[] = "Error transferring router: " . mysqli_error($conn);
                }
            }
            
            // Transfer other devices
            $devices = mysqli_query($conn, "SELECT * FROM tblotherdevices WHERE unitcode = $source_unit");
            while($device = mysqli_fetch_assoc($devices)){
                $sql = "INSERT INTO tblotherdevices (
                    unitcode, devtype, devcompname, devsim1, devsim2, devmodelno, 
                    devmobno1, devmobno2, devimei1, devimei2, devmac, devremarks, entereddatetime
                ) VALUES (
                    '$dest_unit', '{$device['devtype']}', '{$device['devcompname']}', 
                    '{$device['devsim1']}', '{$device['devsim2']}', '{$device['devmodelno']}',
                    '{$device['devmobno1']}', '{$device['devmobno2']}', '{$device['devimei1']}', 
                    '{$device['devimei2']}', '{$device['devmac']}', '{$device['devremarks']}', NOW()
                )";
                if(!mysqli_query($conn, $sql)){
                    $errors[] = "Error transferring device: " . mysqli_error($conn);
                }
            }
            
            if(empty($errors)){
                $message = "Successfully transferred all devices from source unit to destination unit!";
                $message_type = "success";
            } else {
                $message = "Transfer completed with some errors: " . implode(", ", $errors);
                $message_type = "warning";
            }
        }
    } else {
        $message = "Please select valid source and destination units.";
        $message_type = "danger";
    }
}

// Get all offices for dropdown
$offices = mysqli_query($conn, "SELECT * FROM defoffice ORDER BY OFFICE_UNICODE");
?>

<div class="container-fluid py-4">
    <div class="table-card mb-4">
        <div class="card-header">
            <h4><i class="fas fa-exchange-alt me-2"></i>Transfer Unit Data</h4>
            <div class="header-right">
                <div class="window-dots">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fas fa-info-circle me-2"></i>
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>How it works:</strong> This tool copies all devices (computers, routers, other devices) from one unit to another. 
                The destination unit must be empty (no devices) for the transfer to work.
            </div>
            
            <form method="post" class="mb-4">
                <input type="hidden" name="transfer" value="1">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Source Unit (From):</label>
                        <select name="source_unit" class="form-select" required>
                            <option value="">-- Select Source Unit --</option>
                            <?php 
                            mysqli_data_seek($offices, 0);
                            while($office = mysqli_fetch_assoc($offices)): 
                                // Get device count for this unit
                                $comp_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM tblcomputer WHERE unitcode = {$office['OFFCODE']}"))['c'];
                                $router_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as r FROM tblrouter WHERE unitcode = {$office['OFFCODE']}"))['r'];
                                $other_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as o FROM tblotherdevices WHERE unitcode = {$office['OFFCODE']}"))['o'];
                                $total = $comp_c + $router_c + $other_c;
                            ?>
                            <option value="<?php echo $office['OFFCODE']; ?>">
                                <?php echo $office['OFFICE_UNICODE']; ?> - <?php echo $office['OFFICENAME']; ?> (<?php echo $total; ?> devices)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Destination Unit (To):</label>
                        <select name="dest_unit" class="form-select" required>
                            <option value="">-- Select Destination Unit --</option>
                            <?php 
                            mysqli_data_seek($offices, 0);
                            while($office = mysqli_fetch_assoc($offices)): 
                                // Get device count for this unit
                                $comp_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM tblcomputer WHERE unitcode = {$office['OFFCODE']}"))['c'];
                                $router_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as r FROM tblrouter WHERE unitcode = {$office['OFFCODE']}"))['r'];
                                $other_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as o FROM tblotherdevices WHERE unitcode = {$office['OFFCODE']}"))['o'];
                                $total = $comp_c + $router_c + $other_c;
                                $status = ($total == 0) ? "✓ Empty" : "✗ Has $total devices";
                            ?>
                            <option value="<?php echo $office['OFFCODE']; ?>" <?php echo ($total > 0) ? 'disabled' : ''; ?>>
                                <?php echo $office['OFFICE_UNICODE']; ?> - <?php echo $office['OFFICENAME']; ?> (<?php echo $status; ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Are you sure you want to transfer all devices? This action cannot be undone.');">
                            <i class="fas fa-exchange-alt me-1"></i> Transfer Data
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Note:</strong> Only empty destination units (showing "✓ Empty") can be selected for transfer.
            </div>
        </div>
    </div>
</div>
