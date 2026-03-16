<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Get statistics
$stats = [];

// Total users
$sql = "SELECT COUNT(*) as total FROM tbl_user";
$result = mysqli_query($conn, $sql);
$stats['users'] = mysqli_fetch_assoc($result)['total'];

// Total offices
$sql = "SELECT COUNT(*) as total FROM defoffice";
$result = mysqli_query($conn, $sql);
$stats['offices'] = mysqli_fetch_assoc($result)['total'];

// Total computers
$sql = "SELECT COUNT(*) as total FROM tblcomputer";
$result = mysqli_query($conn, $sql);
$stats['computers'] = mysqli_fetch_assoc($result)['total'];

// Total routers
$sql = "SELECT COUNT(*) as total FROM tblrouter";
$result = mysqli_query($conn, $sql);
$stats['routers'] = mysqli_fetch_assoc($result)['total'];

// Total other devices
$sql = "SELECT COUNT(*) as total FROM tblotherdevices";
$result = mysqli_query($conn, $sql);
$stats['other_devices'] = mysqli_fetch_assoc($result)['total'];

// Total units with details entered
$sql = "SELECT COUNT(*) as total FROM tblunitdetail";
$result = mysqli_query($conn, $sql);
$stats['units'] = mysqli_fetch_assoc($result)['total'];

// Recent users
$sql = "SELECT * FROM tbl_user ORDER BY id DESC LIMIT 10";
$recent_users = mysqli_query($conn, $sql);

// Users by office
$sql = "SELECT u.*, d.OFFICE_UNICODE FROM tbl_user u LEFT JOIN defoffice d ON u.unit_id = d.OFFCODE ORDER BY u.id DESC";
$all_users = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-users text-primary"></i>
                <h3><?php echo $stats['users']; ?></h3>
                <p class="mb-0 text-muted">Total Users</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-building text-success"></i>
                <h3><?php echo $stats['offices']; ?></h3>
                <p class="mb-0 text-muted">Total Offices</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-laptop text-primary"></i>
                <h3><?php echo $stats['computers']; ?></h3>
                <p class="mb-0 text-muted">Computers</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-wifi text-warning"></i>
                <h3><?php echo $stats['routers']; ?></h3>
                <p class="mb-0 text-muted">Routers</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-mobile-alt text-info"></i>
                <h3><?php echo $stats['other_devices']; ?></h3>
                <p class="mb-0 text-muted">Other Devices</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 mb-3">
            <div class="stat-card">
                <i class="fas fa-clipboard-check text-success"></i>
                <h3><?php echo $stats['units']; ?></h3>
                <p class="mb-0 text-muted">Units Entered</p>
            </div>
        </div>
    </div>

    <!-- Recent Users Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-gradient text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Recent Added Users</h5>
                    <a href="index.php?page=admin/user_management" class="btn btn-sm btn-info">
                        <i class="fas fa-cog me-1"></i>User Management
                    </a>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-success">
                                <tr>
                                    <th><i class="fas fa-hashtag me-1"></i>ID</th>
                                    <th><i class="fas fa-user me-1"></i>Username</th>
                                    <th><i class="fas fa-medal me-1"></i>Rank</th>
                                    <th><i class="fas fa-id-card me-1"></i>Full Name (EN)</th>
                                    <th><i class="fas fa-id-card me-1"></i>Full Name (NP)</th>
                                    <th><i class="fas fa-building me-1"></i>Office</th>
                                    <th><i class="fas fa-sort-numeric-up me-1"></i>Personal No</th>
                                    <th><i class="fas fa-toggle-on me-1"></i>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Get recent 10 users with rank
                                $recent_users_sql = "SELECT u.*, d.OFFICENAME, d.OFFICE_UNICODE, r.rank_unicode FROM tbl_user u LEFT JOIN defoffice d ON u.unit_id = d.OFFCODE LEFT JOIN def_rank r ON u.rank_code = r.rank_code ORDER BY u.id DESC LIMIT 10";
                                $recent_users_result = mysqli_query($conn, $recent_users_sql);
                                while($user = mysqli_fetch_assoc($recent_users_result)):
                                ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><i class="fas fa-user-circle text-muted me-1"></i><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['rank_unicode'] ?? '-'; ?></td>
                                    <td><?php echo $user['user_full_name']; ?></td>
                                    <td><?php echo $user['user_full_name_np'] ?? '-'; ?></td>
                                    <td><?php echo $user['OFFICENAME'] ?? $user['OFFICE_UNICODE'] ?? 'N/A'; ?></td>
                                    <td><?php echo $user['personal_no'] ?? 'N/A'; ?></td>
                                    <td>
                                        <?php if(isset($user['is_active']) && $user['is_active'] == 'Y'): ?>
                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Inactive</span>
                                        <?php endif; ?>
                                    </td>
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

</div>
