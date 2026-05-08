<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

// Check if user is logged in for the Hero Section
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Fetch user info for Hero
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($user_res);

// Determine profile picture
$profile_pic = 'uploads/person.png';
if (!empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic'])) {
    $profile_pic = 'uploads/' . $user['profile_pic'];
}

// Get order ID
if(isset($_GET['order_id'])){
    $order_id = intval($_GET['order_id']);
} elseif(isset($_SESSION['last_order_id'])){
    $order_id = intval($_SESSION['last_order_id']);
} else {
    die("<div style='text-align:center;padding:50px;'><h3>No order found.</h3><a href='profile.php'>Back to Profile</a></div>");
}

// Fetch order details
$order_query = mysqli_query($conn,"SELECT * FROM orders WHERE id=$order_id");
$order = mysqli_fetch_assoc($order_query);

if(!$order){
    die("<div style='text-align:center;padding:50px;'><h3>Order not found.</h3><a href='profile.php'>Back to Profile</a></div>");
}

$status = $order['status'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Order #<?= $order_id ?> | Siri Medicals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="20"> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#eef2f7; font-family:'Segoe UI', sans-serif; }

        /* REUSED HERO STYLE FROM PROFILE PAGE */
        .profile-hero {
            background: linear-gradient(135deg, #007bff, #00c6ff);
            color:#fff;
            text-align:center;
            padding:40px 20px;
            border-radius:0 0 50% 50% / 0 0 10% 10%;
            margin-bottom:30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .profile-hero img {
            width:100px;
            height:100px;
            border-radius:50%;
            object-fit:cover;
            border:3px solid #fff;
            margin-bottom:10px;
        }
        .profile-hero h2 { margin:0; font-size:24px; font-weight:700; }
        .profile-hero p { margin:2px 0; font-size:14px; opacity:0.9; }

        /* TRACKER STYLING */
        .tracker-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .tracker {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
            position: relative;
        }
        .tracker::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 5%;
            right: 5%;
            height: 4px;
            background: #dee2e6;
            z-index: 0;
        }
        .step {
            width: 33%;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #dee2e6;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: 0.3s;
        }
        .step.completed .circle {
            background: #198754;
            border-color: #198754;
            color: white;
        }
        .step.active .circle {
            background: #007bff;
            border-color: #007bff;
            color: white;
            box-shadow: 0 0 0 8px rgba(0, 123, 255, 0.2);
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .label { font-weight: 600; font-size: 0.85rem; color: #6c757d; }
        .active .label, .completed .label { color: #333; }

        .info-alert {
            border-radius: 12px;
            border: none;
            background: #f0f7ff;
            border-left: 5px solid #007bff;
        }
    </style>
</head>
<body>

<div class="profile-hero">
    <img src="<?= htmlspecialchars($profile_pic); ?>" alt="Profile Picture">
    <h2>Tracking Order #<?= $order_id ?></h2>
    <p><i class="bi bi-person-fill"></i> <?= htmlspecialchars($user['name']); ?></p>
    <a href="profile.php" class="btn btn-light btn-sm mt-2"><i class="bi bi-arrow-left"></i> Back to Profile</a>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card tracker-card p-4">
                <h4 class="text-center fw-bold mb-4">Delivery Status</h4>
                
                <div class="tracker">
                    <?php $s1 = ($status == 'Pending') ? 'active' : 'completed'; ?>
                    <div class="step <?= $s1 ?>">
                        <div class="circle"><i class="bi bi-receipt"></i></div>
                        <div class="label">Confirmed</div>
                    </div>

                    <?php 
                        $s2 = 'pending';
                        if($status == 'Out for Delivery') $s2 = 'active';
                        if($status == 'Delivered') $s2 = 'completed';
                    ?>
                    <div class="step <?= $s2 ?>">
                        <div class="circle"><i class="bi bi-truck"></i></div>
                        <div class="label">On the Way</div>
                    </div>

                    <?php $s3 = ($status == 'Delivered') ? 'completed' : 'pending'; ?>
                    <div class="step <?= $s3 ?>">
                        <div class="circle"><i class="bi bi-house-check"></i></div>
                        <div class="label">Delivered</div>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <span class="badge bg-primary px-3 py-2">Status: <?= htmlspecialchars($status) ?></span>
                </div>

                <?php if($status == 'Out for Delivery'): ?>
                <div class="alert info-alert d-flex align-items-center">
                    <i class="bi bi-bicycle fs-2 me-3 text-primary"></i>
                    <div>
                        <strong>Rider: <?= htmlspecialchars($order['rider_name'] ?? 'Siri Delivery Team') ?></strong><br>
                        Your medicines are being delivered to your doorstep.
                    </div>
                </div>
                <?php endif; ?>

                <?php if($status == 'Delivered'): ?>
                <div class="alert alert-success border-0 text-center py-3">
                    <i class="bi bi-check-circle-fill me-2"></i> <strong>Order Completed!</strong> Thank you for trusting Siri Medicals.
                </div>
                <?php endif; ?>

                
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>