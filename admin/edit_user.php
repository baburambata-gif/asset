<?php
// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

$id = (int)$_GET['id'];

// Get user details
$sql = "SELECT * FROM tbl_user WHERE id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if(!$user){
    die("User not found.");
}

// Handle form submission
if(isset($_POST['update_user'])){
    $username = trim($_POST['username']);
    $user_full_name = trim($_POST['user_full_name']);
    $personal_no = trim($_POST['personal_no']);
    $unit_id = (int)$_POST['unit_id'];
    $user_type_id = (int)$_POST['user_type_id'];
    
    if(!empty($_POST['password'])){
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $sql = "UPDATE tbl_user SET username='$username', password='$password', user_full_name='$user_full_name', 
                personal_no='$personal_no', unit_id=$unit_id, user_type_id=$user_type_id WHERE id=$id";
    } else {
        $sql = "UPDATE tbl_user SET username='$username', user_full_name='$user_full_name', 
                personal_no='$personal_no', unit_id=$unit_id, user_type_id=$user_type_id WHERE id=$id";
    }
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('User updated successfully!');</script>";
        $result = mysqli_query($conn, "SELECT * FROM tbl_user WHERE id = $id");
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}

// Get all offices for dropdown
$sql = "SELECT OFFCODE, OFFICE_UNICODE, OFFICENAME FROM defoffice ORDER BY OFFICENAME";
$offices = mysqli_query($conn, $sql);
?>

<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-edit me-2"></i>Edit User</h4>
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
                <div class="col-md-6">
                    <label class="form-label fw-bold">Username:</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">New Password:</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Full Name:</label>
                    <input type="text" name="user_full_name" class="form-control" value="<?php echo $user['user_full_name']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Personal No.:</label>
                    <input type="text" name="personal_no" class="form-control" value="<?php echo $user['personal_no']; ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Office:</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Select Office</option>
                        <?php while($office = mysqli_fetch_assoc($offices)): ?>
                            <option value="<?php echo $office['OFFCODE']; ?>" <?php echo ($user['unit_id'] == $office['OFFCODE']) ? 'selected' : ''; ?>>
                                <?php echo $office['OFFICENAME']; ?> (<?php echo $office['OFFICE_UNICODE']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">User Type:</label>
                    <select name="user_type_id" class="form-select">
                        <option value="3" <?php echo ($user['user_type_id'] == 3) ? 'selected' : ''; ?>>User</option>
                        <option value="2" <?php echo ($user['user_type_id'] == 2) ? 'selected' : ''; ?>>Admin</option>
                        <option value="1" <?php echo ($user['user_type_id'] == 1) ? 'selected' : ''; ?>>Super Admin</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" name="update_user" class="btn btn-warning">
                        <i class="bi bi-save me-2"></i>Update User
                    </button>
                    <a href="index.php?page=admin/user_management" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
