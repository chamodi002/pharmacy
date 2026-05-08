<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

$success = "";
$error = "";

// LOGIC KEPT EXACTLY THE SAME
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_content = trim($_POST['message']);

    if ($name && $email && $subject && $message_content) {

        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message_content);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Siri Medicals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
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
            padding-top: 60px; /* Offset for fixed navbar */
        }

        .hero-content { position: relative; z-index: 2; text-align: center; }
        .hero h1 { font-size: 48px; font-weight: 800; }
        .hero p { font-size: 18px; opacity: 0.9; }

        /* FORM SECTION SPACING */
        .form-section {
            margin-top: -50px; /* Pulls content into hero */
            margin-bottom: 60px;
            position: relative;
            z-index: 5;
        }

        .form-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            border: none;
        }

        .btn-send {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
            border: none;
            padding: 14px;
            font-weight: 600;
            border-radius: 30px;
            color: white;
            transition: 0.3s;
        }
        .btn-send:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3); color: white; }

        /* INFO BOXES */
        .info-box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
            transition: 0.3s;
        }
        .info-box:hover { transform: translateY(-5px); }
        .info-box i { font-size: 32px; color: #0d6efd; margin-bottom: 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Siri Medicals</a>
        <button class="navbar-toggler navbar-dark" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="upload-prescription.php">Prescription</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                
                <li class="nav-item translate-container">
                    <?php 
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
    <div class="hero-content container">
        <h1>Contact Us</h1>
        <p>We are here to help you with your medical needs</p>
    </div>
</section>

<div class="container form-section">
    <div class="row g-4 justify-content-center">

        <div class="col-lg-7">
            <div class="form-box">
                <?php if($success): ?>
                    <div class="alert alert-success alert-dismissible fade show text-center">
                        <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show text-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email address" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="What is this regarding?" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-send w-100 mt-2">
                        <i class="bi bi-send-fill me-2"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="info-box mb-3">
                <i class="bi bi-geo-alt-fill"></i>
                <h5 class="fw-bold">Address</h5>
                <p class="text-muted mb-0">No 25, Main Street, Kandy, Sri Lanka</p>
            </div>
            <div class="info-box mb-3">
                <i class="bi bi-telephone-fill"></i>
                <h5 class="fw-bold">Phone</h5>
                <p class="text-muted mb-0">+94 77 123 4567</p>
            </div>
            <div class="info-box">
                <i class="bi bi-envelope-fill"></i>
                <h5 class="fw-bold">Email</h5>
                <p class="text-muted mb-0">info@sirimedicals.lk</p>
            </div>
        </div>

    </div>
</div>

<div class="container mb-5">
    <div class="rounded overflow-hidden shadow-sm" style="border: 1px solid #eee;">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.0000000000005!2d80.635!3d7.290!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae45f0c0000000%3A0x0000000000000000!2sKandy%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1690000000000!5m2!1sen!2slk"
        width="100%" height="350" style="border:0;" allowfullscreen loading="lazy"></iframe>
    </div>
</div>

<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container text-center">
        <div class="row text-start">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Siri Medicals</h5>
                <p class="text-secondary small">Your trusted partner for health and wellness. High-quality medicine delivered to your doorstep.</p>
            </div>
            <div class="col-md-4 mb-4 text-md-center">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled small">
                    <li><a href="index.php" class="text-secondary text-decoration-none">Home</a></li>
                    <li><a href="shop.php" class="text-secondary text-decoration-none">Shop</a></li>
                    <li><a href="upload-prescription.php" class="text-secondary text-decoration-none">Prescription</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4 text-md-end">
                <h5 class="fw-bold">Follow Us</h5>
                <div class="fs-5">
                    <i class="bi bi-facebook me-2 text-secondary"></i>
                    <i class="bi bi-instagram me-2 text-secondary"></i>
                    <i class="bi bi-whatsapp text-secondary"></i>
                </div>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small text-secondary mb-0">© <?= date('Y') ?> Siri Medicals. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>