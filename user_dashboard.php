<?php
// Redirect admins to admin dashboard
if(isset($_SESSION['user_type_id']) && $_SESSION['user_type_id'] == 1){
    header("Location: index.php?page=admin/dashboard");
    exit;
}

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$unitcode = $_SESSION['off_code_abhilekh'];

// Get unit details
$sql = "SELECT * FROM tblunitdetail WHERE unitcode = $unitcode";
$qry = mysqli_query($conn, $sql);
$unit_detail = mysqli_fetch_assoc($qry);

// Get statistics for this unit
$sql = "SELECT COUNT(*) as total FROM tblcomputer WHERE unitcode = $unitcode";
$comp_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];

$sql = "SELECT COUNT(*) as total FROM tblrouter WHERE unitcode = $unitcode";
$router_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];

$sql = "SELECT COUNT(*) as total FROM tblotherdevices WHERE unitcode = $unitcode";
$other_count = mysqli_fetch_assoc(mysqli_query($conn, $sql))['total'];

// Get office name
$sql = "SELECT OFFICE_UNICODE FROM defoffice WHERE OFFCODE = $unitcode";
$office_name = mysqli_fetch_assoc(mysqli_query($conn, $sql))['OFFICE_UNICODE'];
?>

<div class="container-fluid py-4">

    <!-- Page Header -->


    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-laptop text-primary"></i>
                <h3><?php echo $comp_count; ?></h3>
                <p class="mb-0 text-muted">Computers</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-wifi text-warning"></i>
                <h3><?php echo $router_count; ?></h3>
                <p class="mb-0 text-muted">Routers</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-mobile-alt text-info"></i>
                <h3><?php echo $other_count; ?></h3>
                <p class="mb-0 text-muted">Other Devices</p>
            </div>
        </div>
    </div>

    <!-- Unit Status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Unit Status</h5>
                    <?php if($unit_detail): ?>
                    <a href="index.php?page=home" class="btn btn-sm btn-light">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if($unit_detail): ?>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-building fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Unit</small>
                                    <strong><?php echo $office_name; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-map-marker-alt fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">District</small>
                                    <strong>
                                    <?php 
                                    $sql = "SELECT distname FROM defdistrict WHERE districtid = {$unit_detail['unitdistrict']}";
                                    $dist = mysqli_fetch_assoc(mysqli_query($conn, $sql));
                                    echo $dist['distname'] ?? 'N/A';
                                    ?>
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-envelope fa-2x text-info"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <strong><?php echo $unit_detail['emailid']; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-phone fa-2x text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Phone</small>
                                    <strong><?php echo $unit_detail['phoneno']; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-user-tie fa-2x text-secondary"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Focal Officer</small>
                                    <strong><?php echo $unit_detail['focalofficer']; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-mobile fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Mobile No.</small>
                                    <strong><?php echo $unit_detail['mobileno']; ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Unit details not filled yet. Please update your unit information.
                    </div>
                    <a href="index.php?page=home" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i>Add Unit Details
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
