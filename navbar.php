<?php

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$is_super_admin = isset($_SESSION['user_type_id']) && $_SESSION['user_type_id'] == 1;
$is_admin = isset($_SESSION['user_type_id']) && ($_SESSION['user_type_id'] == 1 || $_SESSION['user_type_id'] == 2);
$user_name = $_SESSION['user'] ?? '';
$user_office = $_SESSION['user_office'] ?? '';

// Get user's rank and username for display
$user_rank = '';
$user_username = '';
$user_full_name_np = '';
if(isset($_SESSION['user_id']) && isset($_SESSION['off_code_abhilekh'])){
    $user_id = $_SESSION['user_id'];
    $rank_sql = "SELECT r.rank_unicode, u.username, u.user_full_name_np FROM tbl_user u LEFT JOIN def_rank r ON u.rank_code = r.rank_code WHERE u.id = $user_id";
    $rank_qry = mysqli_query($conn, $rank_sql);
    if($rank_arr = mysqli_fetch_array($rank_qry)){
        $user_rank = $rank_arr['rank_unicode'] ?? '';
        $user_username = $rank_arr['username'] ?? '';
        $user_full_name_np = $rank_arr['user_full_name_np'] ?? '';
    }
}

// Get office name for display
$office_display = '';
if(isset($_SESSION['off_code_abhilekh'])){
    $off_code = $_SESSION['off_code_abhilekh'];
    $sql="SELECT OFFICE_UNICODE from defoffice where offcode='$off_code'";
    $qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $arr=mysqli_fetch_array($qry);
    $office_display = $arr ? $arr['OFFICE_UNICODE'] : '';
}

$user_display_name = $user_rank ? $user_rank . ' ' . $user_full_name_np : $user_full_name_np;
?>

<!-- Bootstrap 5 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="images/army_logo.png" alt="Logo" style="width:40px;height:auto;" class="me-2">
            <div class="d-none d-md-block">
                <span class="fw-bold "><i class="fas fa-server me-1"></i>ITAMS</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if($is_super_admin): ?>
                <!-- Admin Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cogs me-1"></i> Admin Panel
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=admin/dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/user_management">
                            <i class="fas fa-users me-2"></i>User Management</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/defoffice">
                            <i class="fas fa-building me-2"></i>Office Management</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="Documentation.html" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Documentation</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-file-alt me-1"></i> Reports
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=admin/all_computers">
                            <i class="fas fa-laptop me-2"></i>All Computers</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/all_routers">
                            <i class="fas fa-wifi me-2"></i>All Routers</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/all_devices">
                            <i class="fas fa-mobile-alt me-2"></i>All Devices</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/unit_report">
                            <i class="fas fa-chart-bar me-2"></i>Unit-wise Report</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/date_wise_report">
                            <i class="fas fa-calendar-alt me-2"></i>Date-wise Report</a></li>
                        <li><a class="dropdown-item" href="index.php?page=admin/unit_transfer">
                            <i class="fas fa-exchange-alt me-2"></i>Transfer Unit Data</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <!-- Always show for logged in users -->
                <?php if($is_admin): ?>
                <!-- Regular User Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home">
                        <i class="fas fa-building me-1"></i> युनिट विवरण
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=comp_detail">
                        <i class="fas fa-laptop me-1"></i> कम्प्युटरहरु
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=device_detail">
                        <i class="fas fa-wifi me-1"></i> राउटरहरु
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=other_devices">
                        <i class="fas fa-mobile-alt me-1"></i> मोबाईल तथा अन्य उपकरणहरु
                    </a>
                </li>
                
                <?php if($is_admin && isset($_SESSION['off_code_abhilekh']) && $_SESSION['off_code_abhilekh']==821): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-clipboard-check me-1"></i> ईन्ट्री भएका उपकरणहरु
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=comp_report">
                            <i class="fas fa-laptop me-2"></i>ईन्ट्री भएका कम्प्युटरहरु</a></li>
                        <li><a class="dropdown-item" href="index.php?page=router_detail">
                            <i class="fas fa-wifi me-2"></i>ईन्ट्री भएका राउटरहरु</a></li>
                        <li><a class="dropdown-item" href="index.php?page=other_devices_report">
                            <i class="fas fa-mobile-alt me-2"></i>ईन्ट्री भएका उपकरणहरु</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link" href="user_guide.php" target="_blank">
                        <i class="fas fa-book me-1"></i> प्रयोगकर्ता गाईड
                    </a>
                </li>
            </ul>
            
            <?php if($is_logged_in): ?>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                            
                        <?php if($is_admin): ?>
                            <span class="badge bg-danger ms-1">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-danger ms-1">User</span>
                        <?php endif; ?> &nbsp;
                        <i class="fas fa-user-circle me-1"></i>    
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted">
                            <small><i class="fas fa-user me-1"></i> <?php echo htmlspecialchars($user_display_name); ?></small>
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php">
                            <i class="fas fa-user me-2"></i>प्रोफाईल (Profile)</a></li>
                        <li><a class="dropdown-item" href="index.php?page=office_users">
                            <i class="fas fa-users me-2"></i>युनिट प्रयोगकर्ताहरु</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- User Info Bar -->
<?php if($is_logged_in && $office_display): ?>
<div class="user-info-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="office-name"><i class="fas fa-building me-2"></i>श्री <?php echo htmlspecialchars($office_display); ?></span>
            </div>
           
        </div>
    </div>
</div>
<?php endif; ?>
