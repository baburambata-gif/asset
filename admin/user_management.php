<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Handle form submissions
if(isset($_POST['add_user'])){
    $username = trim($_POST['username']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $user_full_name = trim($_POST['user_full_name']);
    $personal_no = trim($_POST['personal_no']);
    $unit_id = (int)$_POST['unit_id'];
    $user_type_id = (int)$_POST['user_type_id'];
    
    $sql = "INSERT INTO tbl_user (username, password, user_full_name, personal_no, unit_id, user_type_id) 
            VALUES ('$username', '$password', '$user_full_name', '$personal_no', $unit_id, $user_type_id)";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('User added successfully!');</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    if($id != $_SESSION['user_id']){ // Don't delete self
        $sql = "DELETE FROM tbl_user WHERE id = $id";
        mysqli_query($conn, $sql);
        header("Location: index.php?page=admin/user_management");
        exit;
    }
}

// Handle activate/deactivate
if(isset($_GET['toggle_status'])){
    $id = (int)$_GET['toggle_status'];
    if($id != $_SESSION['user_id']){ // Don't toggle self
        $current_status = $_GET['current_status'];
        $new_status = ($current_status == 'Y') ? 'N' : 'Y';
        $sql = "UPDATE tbl_user SET is_active = '$new_status' WHERE id = $id";
        mysqli_query($conn, $sql);
    }
    header("Location: index.php?page=admin/user_management");
    exit;
}

// Get all users with office info
$sql = "SELECT u.*, d.OFFICENAME, d.OFFICE_UNICODE 
        FROM tbl_user u 
        LEFT JOIN defoffice d ON u.unit_id = d.OFFCODE 
        ORDER BY u.id DESC";
$users = mysqli_query($conn, $sql);

// Get all offices for dropdown
$sql = "SELECT OFFCODE, OFFICE_UNICODE, OFFICENAME FROM defoffice ORDER BY OFFICENAME";
$offices = mysqli_query($conn, $sql);
?>

<div class="container-fluid py-4">
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-user-plus me-2"></i>Add New User</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Username:</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Full Name:</label>
                    <input type="text" name="user_full_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Personal No.:</label>
                    <input type="text" name="personal_no" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Office:</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Select Office</option>
                        <?php while($office = mysqli_fetch_assoc($offices)): ?>
                            <option value="<?php echo $office['OFFCODE']; ?>">
                                <?php echo $office['OFFICENAME']; ?> (<?php echo $office['OFFICE_UNICODE']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">User Type:</label>
                    <select name="user_type_id" class="form-select">
                        <option value="3">User</option>
                        <option value="2">Admin</option>
                        <option value="1">Super Admin</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" name="add_user" class="btn btn-primary w-100">
                        <i class="fas fa-plus-circle me-2"></i>Add User
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-users me-2"></i>All Users</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable mb-0">
                <thead class="table-dark">
                    <tr>
                        <th colspan="8" class="text-center py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-users me-2"></i>Users List</span>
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
                        <th><i class="fas fa-user me-1"></i>Username</th>
                        <th><i class="fas fa-id-card me-1"></i>Full Name</th>
                        <th><i class="fas fa-id-card-alt me-1"></i>Personal No.</th>
                        <th><i class="fas fa-building me-1"></i>Office</th>
                        <th><i class="fas fa-user-tag me-1"></i>User Type</th>
                        <th><i class="fas fa-toggle-on me-1"></i>Status</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['user_full_name']; ?></td>
                        <td><?php echo $user['personal_no']; ?></td>
                        <td><?php echo $user['OFFICENAME'] ?? 'N/A'; ?></td>
                        <td>
                            <?php if($user['user_type_id'] == 1): ?>
                                <span class="badge bg-danger"><i class="fas fa-crown me-1"></i>Super Admin</span>
                            <?php elseif($user['user_type_id'] == 2): ?>
                                <span class="badge bg-primary"><i class="fas fa-user-shield me-1"></i>Admin</span>
                            <?php else: ?>
                                <span class="badge bg-success"><i class="fas fa-user me-1"></i>User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($user['is_active'] == 'Y'): ?>
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><i class="fas fa-times me-1"></i>Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <a href="index.php?page=admin/user_management&toggle_status=<?php echo $user['id']; ?>&current_status=<?php echo $user['is_active']; ?>" 
                               class="btn btn-sm <?php echo $user['is_active'] == 'Y' ? 'btn-secondary' : 'btn-success'; ?>" 
                               onclick="return confirm('Are you sure you want to <?php echo $user['is_active'] == 'Y' ? 'deactivate' : 'activate'; ?> this user?')"
                               title="<?php echo $user['is_active'] == 'Y' ? 'Deactivate' : 'Activate'; ?>">
                                <i class="fas <?php echo $user['is_active'] == 'Y' ? 'fa-user-minus' : 'fa-user-check'; ?>"></i>
                            </a>
                            <?php endif; ?>
                            <a href="index.php?page=admin/edit_user&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <a href="index.php?page=admin/user_management&delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
