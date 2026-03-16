<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("config.php");

$error = '';
$success = '';

if(isset($_POST['register'])){
    $username = trim($_POST['username_personal_no']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $full_name = trim($_POST['full_name']);
    $full_name_np = trim($_POST['full_name_np']);
    $personal_no = trim($_POST['username_personal_no']);
    $unit_id = (int)$_POST['unit_id'];
    $rank_code = (int)$_POST['rank_code'];
    
    // Validation
    if(empty($username) || empty($password) || empty($full_name) || empty($unit_id) || empty($rank_code)){
        $error = "All fields are required";
    } elseif($password !== $confirm_password){
        $error = "Passwords do not match";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters";
    } else {
        // Check if username already exists
        $check_sql = "SELECT id FROM tbl_user WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if(mysqli_num_rows($check_result) > 0){
            $error = "Username already exists";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO tbl_user (username, password, user_full_name, user_full_name_np, personal_no, unit_id, rank_code, user_type_id, is_active) 
                           VALUES ('$username', '$hashed_password', '$full_name', '$full_name_np', '$personal_no', $unit_id, $rank_code, 2, 'N')";
            
            if(mysqli_query($conn, $insert_sql)){
                $success = "Registration successful! Your account is pending approval by admin.";
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ne">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IT Assets Management System</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, rgba(56, 239, 125, 0.3) 0%, rgba(17, 153, 142, 0.3) 100%), #f0f4f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 0;
        }
        .register-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        .register-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .register-logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .register-logo img {
            width: 50px;
            height: 50px;
        }
        .register-title {
            font-size: 16px;
            font-weight: 600;
            color: #c30000;
            text-align: center;
            margin-top: 8px;
        }
        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .form-control, .form-select {
            border: 1px solid #ddd;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 13px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a365d;
            box-shadow: none;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-right: none;
            color: #666;
            font-size: 13px;
        }
        .input-group .form-control {
            border-left: none;
        }
        .btn-register {
            background: #1a365d;
            color: white;
            border: none;
            padding: 10px;
            font-weight: 500;
            border-radius: 6px;
            width: 100%;
            margin-top: 10px;
            font-size: 14px;
        }
        .btn-register:hover {
            background: #2c5282;
        }
        .toggle-password {
            border: 1px solid #ddd;
            border-left: none;
            background: #f8f9fa;
        }
        .toggle-password:hover {
            background: #e9ecef;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }
        .login-link a {
            color: #1a365d;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .form-text {
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="register-card">
        <div class="register-logo">
            <img src="images/army_logo.png" alt="Logo">
            <div class="register-title">सूचना प्रविधि उपकरण व्यवस्थापन प्रणाली</div>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger py-2" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success py-2" role="alert">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="mb-2">
                <label for="personal_no" class="form-label">Personal No. <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" class="form-control" id="username_personal_no" name="username_personal_no" 
                           required placeholder="Enter personal number" 
                           pattern="[0-9]*" inputmode="numeric"
                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                           value="<?php echo htmlspecialchars($_POST['username_personal_no'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="mb-2">
                <label for="full_name" class="form-label">Full Name (English) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           required placeholder="Enter full name in English"
                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="mb-2">
                <label for="full_name_np" class="form-label">पूरा नाम (नेपालीमा)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="full_name_np" name="full_name_np" 
                           placeholder="नेपालीमा नाम लेख्नुहोस्"
                           value="<?php echo htmlspecialchars($_POST['full_name_np'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="mb-2">
                <label for="rank_code" class="form-label">Rank <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-star"></i></span>
                    <select class="form-select" id="rank_code" name="rank_code" required>
                        <option value="">Select Rank</option>
                        <?php
                        $rank_sql = "SELECT rank_code, rank_unicode FROM def_rank WHERE is_active='Y' ORDER BY rank_level, rank_unicode";
                        $rank_result = mysqli_query($conn, $rank_sql);
                        while($rank_row = mysqli_fetch_assoc($rank_result)){
                            echo "<option value='{$rank_row['rank_code']}'>{$rank_row['rank_unicode']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-2">
                <label for="unit_id" class="form-label">Office <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                    <select class="form-select" id="unit_id" name="unit_id" required>
                        <option value="">Select Office</option>
                        <?php
                        $office_sql = "SELECT OFFCODE, OFFICE_UNICODE FROM defoffice WHERE `STATUS`=1 ORDER BY OFFICE_UNICODE";
                        $office_result = mysqli_query($conn, $office_sql);
                        while($office_row = mysqli_fetch_assoc($office_result)){
                            echo "<option value='{$office_row['OFFCODE']}'>{$office_row['OFFICE_UNICODE']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-2">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" 
                           required placeholder="Enter password">
                    <button class="btn btn-outline-secondary toggle-password" type="button" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="mb-2">
                <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           required placeholder="Confirm password">
                    <button class="btn btn-outline-secondary toggle-password" type="button" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" name="register" class="btn btn-register">
                <i class="fas fa-user-plus me-2"></i>Register
            </button>
        </form>            
     
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const btn = input.nextElementSibling;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>
