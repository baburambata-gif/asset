<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("config.php");

$error = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM tbl_user WHERE LOWER(username)=LOWER('$username')";
    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($result)){
        if(password_verify($password, $row['password'])){
            // Check if account is active
            if($row['is_active'] != 'Y'){
                $error = "Your account is not active. Please contact admin for approval.";
            } else {
                $_SESSION['off_code_abhilekh'] = $row['unit_id'];
                $_SESSION['user_office'] = $row['user_full_name'];
                $_SESSION['user'] = $row['user_full_name'];
                $_SESSION['comp_code'] = $row['personal_no'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type_id'] = $row['user_type_id'];
                if($row['user_type_id'] == 1){
                    header("Location: index.php?page=admin/dashboard");
                } else {
                    header("Location: index.php?page=user_dashboard");
                }
                exit;
            }
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="ne">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IT Assets Management System</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, rgba(56, 239, 125, 0.3) 0%, rgba(17, 153, 142, 0.3) 100%), #f0f4f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 380px;
            padding: 20px;
        }
        .login-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-logo img {
            width: 60px;
            height: 60px;
        }
        .login-title {
            font-size: 18px;
            font-weight: 600;
            color: #c30000;
            text-align: center;
            margin-top: 10px;
        }
        .login-subtitle {
            font-size: 12px;
            color: #666;
            text-align: center;
            margin-top: 5px;
        }
        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1px solid #ddd;
            padding: 10px 12px;
            border-radius: 6px;
            height: 42px;
        }
        .form-control:focus {
            border-color: #1a365d;
            box-shadow: none;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-right: none;
            color: #666;
        }
        .input-group .form-control {
            border-left: none;
        }
        .btn-login {
            background: #1a365d;
            color: white;
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 6px;
            width: 100%;
            margin-top: 10px;
        }
        .btn-login:hover {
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
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .register-link a {
            color: #1a365d;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #999;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <img src="images/army_logo.png" alt="Logo">
            <div class="login-title text-success">सूचना प्रविधि उपकरण व्यवस्थापन प्रणाली</div>
            <div class="login-subtitle">IT Assets Management System</div>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger py-2" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="username" name="username" required placeholder="Enter username">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Enter password">
                    <button class="btn btn-outline-secondary toggle-password" type="button" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" name="login" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
        
        <div class="footer-text">
            &copy; <?php echo date('Y'); ?> Directorate of Cyber Security
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const btn = input.nextElementSibling.nextElementSibling;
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
