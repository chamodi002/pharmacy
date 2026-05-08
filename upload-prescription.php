<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

$message = "";
$message_type = "";

if (isset($_POST['upload'])) {
    $patient_name    = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $patient_email   = mysqli_real_escape_string($conn, $_POST['patient_email']);
    $patient_phone   = mysqli_real_escape_string($conn, $_POST['patient_phone']);
    $patient_address = mysqli_real_escape_string($conn, $_POST['patient_address']);
    
    if (!empty($_FILES['prescription']['name'])) {
        $allowedTypes = ['jpg','jpeg','png','pdf'];
        $fileExt = strtolower(pathinfo($_FILES['prescription']['name'], PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            $message = "Only JPG, PNG, or PDF files are allowed.";
            $message_type = "danger";
        } else {
            if (!is_dir('uploads')) mkdir('uploads', 0777, true);

            $filename = time() . "_" . uniqid() . "." . $fileExt;
            $filepath = "uploads/" . $filename;

            if (move_uploaded_file($_FILES['prescription']['tmp_name'], $filepath)) {
                // Insert prescription with the logged-in user's ID
                $stmt = $conn->prepare("INSERT INTO prescriptions
                    (user_id, patient_name, patient_email, patient_phone, patient_address, file_path, status, uploaded_at)
                    VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
                $stmt->bind_param("isssss", $user_id, $patient_name, $patient_email, $patient_phone, $patient_address, $filepath);
                $stmt->execute();
                $stmt->close();

                $message = "Prescription uploaded successfully! Our pharmacist will contact you soon.";
                $message_type = "success";
            } else {
                $message = "File upload failed. Please try again.";
                $message_type = "danger";
            }
        }
    } else {
        $message = "Please select a prescription file.";
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Prescription | Siri Medicals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        /* --- FIXED NAVBAR STYLING --- */
        .navbar {
            background: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 24px;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: 0.3s;
        }

        .navbar .nav-link:hover, 
        .navbar .nav-link.active {
            color: #0d6efd !important;
        }

        /* NEAT TRANSLATION BUTTON ALIGNMENT */
        .translate-container {
            margin-left: 15px;
            display: flex;
            align-items: center;
        }

        /* --- HERO SECTION --- */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('uploads/PixVerse_Image_Effect_prompt_i want to create .jpg') center/cover no-repeat;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding-top: 60px; /* Space for fixed navbar */
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        /* --- FORM CARD --- */
        .invoice-box {
            max-width: 700px;
            margin: -50px auto 60px auto; /* Pulls form up into hero */
            background: #fff;
            padding: 40px;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border-radius: 12px;
            position: relative;
            z-index: 5;
        }

        .btn-upload {
            padding: 12px 0;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">Siri Medicals</a>
        
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link active" href="upload-prescription.php">Prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                
                <li class="nav-item translate-container">
                    <?php 
                        // This calls your translation function/button from header_translate.php
                        if(function_exists('render_translate_btn')){
                            render_translate_btn();
                        }
                    ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container text-center">
        <h1>Upload Your Prescription</h1>
        <p>Fast • Secure • Trusted Pharmacy Service</p>
    </div>
</section>

<div class="container">
    <div class="invoice-box">
        <?php if($message): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h5 class="text-center fw-bold mb-4">Patient & Order Details</h5>

        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="patient_name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="patient_email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="text" name="patient_phone" class="form-control" placeholder="07X XXX XXXX" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Prescription File</label>
                <input type="file" name="prescription" class="form-control" required>
                <small class="text-muted">JPG, PNG, PDF only</small>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Delivery Address</label>
                <textarea name="patient_address" class="form-control" placeholder="Enter full address..." rows="3" required></textarea>
            </div>
            <div class="col-12 text-center mt-4">
                <button type="submit" name="upload" class="btn btn-primary btn-upload w-50">
                    <i class="bi bi-upload me-2"></i> Submit Prescription
                </button>
            </div>
        </form>
    </div>
</div>

<footer class="bg-dark text-white pt-5 pb-3">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <h5 class="fw-bold mb-3">Siri Medicals</h5>
        <p class="text-secondary">Your trusted pharmacy for all medical needs. Quality medicines at your doorstep.</p>
      </div>

      <div class="col-md-3">
        <h5 class="fw-bold mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
          <li><a href="shop.php" class="text-white-50 text-decoration-none">Shop</a></li>
          <li><a href="contact.php" class="text-white-50 text-decoration-none">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-md-3">
        <h5 class="fw-bold mb-3">Contact Us</h5>
        <p class="text-secondary"><i class="bi bi-telephone me-2"></i> +94 76 123 4567</p>
        <p class="text-secondary"><i class="bi bi-envelope me-2"></i> info@sirimedicals.lk</p>
      </div>

      <div class="col-md-3">
        <h5 class="fw-bold mb-3">Our Location</h5>
        <div class="rounded overflow-hidden" style="height: 150px;">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.0000000000005!2d80.635!3d7.290!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae45f0c0000000%3A0x0000000000000000!2sKandy%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1690000000000!5m2!1sen!2slk" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
    <div class="text-center pt-4 border-top border-secondary mt-4 text-secondary">
      <small>© <?= date('Y') ?> Siri Medicals. All rights reserved.</small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>