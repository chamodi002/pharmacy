<?php
session_start();
require_once '../includes/db.php';
$message = '';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = md5($_POST['password']);

    $res = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($res)){
        $_SESSION['admin'] = $email;
        header("Location: dashboard.php");
        exit;
    }else{
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Siri Medicals</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fb; /* SAME as dashboard */
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-wrapper {
    width: 950px;
    max-width: 95%;
    height: 550px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08); /* same card shadow */
    display: flex;
    overflow: hidden;
}

/* LEFT SIDE */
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

/* RIGHT SIDE */
.login-right {
    width: 50%;
    background: url('uploads/herbal-products.jpg') no-repeat center center; /* <-- add your image path here */
    background-size: cover;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Optional: overlay for better text readability */
.login-right .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(13, 110, 253, 0.6); /* adjust opacity/color as needed */
    z-index: 1;
}

.login-right h3 {
    color: white;
    text-align: center;
    z-index: 2; /* above overlay */
    font-weight: 600;
}

/* INPUT FIELDS */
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

/* LOGIN BUTTON */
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

/* RIGHT SIDE */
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

/* ERROR MESSAGE */
.message {
    background: #ffe3e3;
    color: #b02a37;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 15px;
}

/* Responsive */
@media(max-width:768px){
    .login-wrapper {flex-direction: column; height:auto;}
    .login-left, .login-right {width:100%; padding:40px;}
    .login-right {display:none;}
}
</style>
</head>
<body>

<div class="login-wrapper">

    <!-- LEFT SIDE -->
    <div class="login-left">
        <h2>Siri Medicals Admin</h2>
        <p>Login to manage your pharmacy system</p>

        <?php if($message) echo "<div class='message'>$message</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <div class="form-group">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <input type="checkbox" id="remember">
                    <label for="remember" class="small text-muted"> Remember me</label>
                </div>
                <a href="#" class="small text-decoration-none text-primary">Forgot password?</a>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100">Login</button>
        </form>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-right">
        <h3>Admin Control Panel<br>Siri Medicals</h3>
    </div>

</div>

</body>
</html>
