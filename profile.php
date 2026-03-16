<?php
// Include config for database connection
require_once 'config.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle profile update
if(isset($_POST['update_profile'])){
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $sql = "SELECT password FROM tbl_user WHERE id = $user_id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if(!password_verify($current_password, $row['password'])){
        echo "<script>alert('Current password is incorrect!');</script>";
    } elseif(empty($new_password)){
        echo "<script>alert('Please enter a new password!');</script>";
    } elseif($new_password !== $confirm_password){
        echo "<script>alert('New password and confirm password do not match!');</script>";
    } elseif(strlen($new_password) < 6){
        echo "<script>alert('Password must be at least 6 characters!');</script>";
    } else {
        // Update password
        $password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE tbl_user SET password='$password' WHERE id=$user_id";
        
        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Password updated successfully!');</script>";
        } else {
            echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
        }
    }
}

// Get user data
$sql = "SELECT u.*, r.rank_unicode, o.OFFICE_UNICODE 
        FROM tbl_user u 
        LEFT JOIN def_rank r ON u.rank_code = r.rank_code 
        LEFT JOIN defoffice o ON u.unit_id = o.OFFCODE 
        WHERE u.id = $user_id";
$qry = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$user = mysqli_fetch_array($qry);

$pageTitle = "Profile - IT Assets Management System";
include 'header.php';
?>

<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>प्रोफाइल (Profile)</h5>
                    <button type="button" class="btn btn-success btn-sm" onclick="toggleEdit()">
                        <i class="fas fa-edit me-1"></i> Change Password
                    </button>
                </div>
                <div class="card-body">
                    <!-- View Mode -->
                    <div id="viewMode">
                        <div class="row">
                            <div class="col-md-4 text-center mb-4">
                                <div class="avatar-circle mx-auto mb-3">
                                    <i class="fas fa-user fa-4x text-success"></i>
                                </div>
                                <h5><?php echo htmlspecialchars($user['rank_unicode'] ?? ''); ?></h5>
                                <p class="text-muted"><?php echo htmlspecialchars($user['user_full_name_np']); ?></p>
                                <?php if($user['user_type_id'] == 1): ?>
                                    <span class="badge bg-danger">Super Admin</span>
                                <?php elseif($user['user_type_id'] == 2): ?>
                                    <span class="badge bg-warning text-dark">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">User</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>पद (Rank):</strong></td>
                                        <td><?php echo htmlspecialchars($user['rank_unicode'] ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>नाम (Name):</strong></td>
                                        <td><?php echo htmlspecialchars($user['user_full_name_np']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>युनिट/कार्यालय (Unit/Office):</strong></td>
                                        <td><?php echo htmlspecialchars($user['OFFICE_UNICODE'] ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Username:</strong></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>दर्जा नं (Personal No.):</strong></td>
                                        <td><?php echo htmlspecialchars($user['personal_no'] ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>स्थिति (Status):</strong></td>
                                        <td>
                                            <?php if($user['is_active'] == 'Y'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Mode - Change Password -->
                    <div id="editMode" style="display: none;">
                        <form method="post">
                            <div class="row">
                                <div class="col-md-4 text-center mb-4">
                                    <div class="avatar-circle mx-auto mb-3">
                                        <i class="fas fa-user fa-4x text-primary"></i>
                                    </div>
                                    <h5><?php echo htmlspecialchars($user['rank_unicode'] ?? ''); ?></h5>
                                    <p class="text-muted"><?php echo htmlspecialchars($user['user_full_name_np']); ?></p>
                                </div>
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">पद (Rank):</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['rank_unicode'] ?? '-'); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">नाम (Name):</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['user_full_name_np']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">युनिट/कार्यालय (Unit/Office):</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['OFFICE_UNICODE'] ?? '-'); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Username:</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                    </div>
                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-key me-1"></i> Change Password</h6>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">हालको पासवर्ड (Current Password):</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">नया पासवर्ड (New Password):</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                        <small class="text-muted">Minimum 6 characters</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">पासवर्ड पुष्टि (Confirm New Password):</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="submit" name="update_profile" class="btn btn-success">
                                            <i class="fas fa-save me-1"></i> Update Password
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="toggleEdit()">
                                            <i class="fas fa-times me-1"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleEdit() {
    var viewMode = document.getElementById('viewMode');
    var editMode = document.getElementById('editMode');
    
    if (viewMode.style.display === 'none') {
        viewMode.style.display = 'block';
        editMode.style.display = 'none';
    } else {
        viewMode.style.display = 'none';
        editMode.style.display = 'block';
    }
}
</script>

<style>
.avatar-circle {
    width: 120px;
    height: 120px;
    background: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php include 'footer.php'; ?>
