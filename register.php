<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

$message = "";

if(isset($_POST['register'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $message = "Email already registered!";
    } else {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users(name,email,phone,password) VALUES('$name','$email','$phone','$hashedPass')");
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;
        header("Location: profile.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration | Siri Medicals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fb;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-wrapper {
    width: 900px;
    max-width: 95%;
    height: 600px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    display: flex;
    overflow: hidden;
}

.login-left {
    width: 50%;
    padding: 60px 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-left h2 {
    font-weight: 700;
    color: #0d6efd;
    margin-bottom: 10px;
}

.login-left p {
    color: #6c757d;
    margin-bottom: 30px;
}

.login-right {
    width: 50%;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-right::before {
    content: "";
    position: absolute;
    width: 500px;
    height: 500px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -120px;
    right: -120px;
}

.login-right h3 {
    color: white;
    text-align: center;
    z-index: 2;
    font-weight: 600;
}

.form-control {
    border-radius: 30px;
    padding: 12px 20px 12px 45px;
    background: #eef3ff;
    border: 1px solid #dbe5ff;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.1rem rgba(13,110,253,.25);
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

.form-group {
    position: relative;
    margin-bottom: 20px;
}

.btn-login {
    border-radius: 30px;
    padding: 12px;
    background: #0d6efd;
    border: none;
    font-weight: 600;
    color: white;
    transition: 0.3s;
}

.btn-login:hover {
    background: #0b5ed7;
}

.message {
    background: #ffe3e3;
    color: #b02a37;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 15px;
}

@media(max-width:768px){
    .login-wrapper {flex-direction: column; height:auto;}
    .login-left, .login-right {width:100%; padding:40px;}
    .login-right {display:none;}
}
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-left">
        <h2>Siri Medicals</h2>
        <p>Create a new account</p>

        <?php if($message) echo "<div class='message'>$message</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <i class="bi bi-person input-icon"></i>
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="form-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="form-group">
                <i class="bi bi-telephone input-icon"></i>
                <input type="text" name="phone" class="form-control" placeholder="Phone" required>
            </div>
            <div class="form-group">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" name="register" class="btn btn-login w-100">Register</button>
        </form>

        <p class="mt-3">Already have an account? <a href="login.php" class="text-primary">Login</a></p>
    </div>

    <div class="login-right">
        <h3>Welcome to<br>Siri Medicals</h3>
    </div>
</div>

</body>
</html>
