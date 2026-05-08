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

// --- DELETE LOGIC START ---
if (isset($_GET['delete_order'])) {
    $order_id = intval($_GET['delete_order']);
    mysqli_query($conn, "DELETE FROM orders WHERE id=$order_id AND user_id=$user_id");
    header("Location: profile.php"); // Refresh page
    exit;
}

if (isset($_GET['delete_pre'])) {
    $pre_id = intval($_GET['delete_pre']);
    // Get file path to remove from server
    $res = mysqli_query($conn, "SELECT file_path FROM prescriptions WHERE id=$pre_id AND user_id=$user_id");
    $data = mysqli_fetch_assoc($res);
    if ($data && file_exists($data['file_path'])) {
        unlink($data['file_path']);
    }
    mysqli_query($conn, "DELETE FROM prescriptions WHERE id=$pre_id AND user_id=$user_id");
    header("Location: profile.php"); // Refresh page
    exit;
}
// --- DELETE LOGIC END ---

// Fetch user info
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($user_res);

// Determine default profile picture
$profile_pic = 'uploads/person.png';
if (!empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic'])) {
    $profile_pic = 'uploads/' . $user['profile_pic'];
}

// Fetch user orders
$orders_res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id ORDER BY id DESC");

// Fetch user prescriptions
$prescriptions_res = mysqli_query($conn, "SELECT * FROM prescriptions WHERE user_id=$user_id ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Siri Medicals</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f8f9fa; font-family:'Segoe UI',sans-serif; padding-top: 70px; }

/* NAVBAR */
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

    .navbar .nav-link:hover {
        color: #0d6efd !important;
    }

    .translate-container {
        margin-left: 15px;
        display: flex;
        align-items: center;
    }
/* HERO */
.profile-hero {
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color:#fff;
    text-align:center;
    padding:60px 20px;
    border-radius:0 0 50px 50px;
    margin-bottom:40px;
}
.profile-hero img {
    width:130px; height:130px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid rgba(255,255,255,0.3);
    margin-bottom:15px;
}

.section-title {
    font-weight:700; color:#007bff;
    margin-bottom:25px;
    border-left: 5px solid #007bff;
    padding-left: 15px;
}

.card { border:none; border-radius:15px; transition:0.3s; }
.card:hover { transform: translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.1); }

footer {
    margin-top:50px; padding:30px;
    background:#fff; text-align:center;
    border-top: 1px solid #dee2e6;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Siri Medicals</a>
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item">
                    <?php if(function_exists('render_translate_btn')) render_translate_btn(); ?>
                </li>
                <li class="nav-item ms-lg-3"><a class="btn btn-light btn-sm fw-bold" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="profile-hero">
    <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile">
    <h2 class="fw-bold"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></h2>
    <p class="mb-0 opacity-75"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
</div>

<div class="container">

    <h4 class="section-title">My Orders</h4>
    <?php if(mysqli_num_rows($orders_res) > 0): ?>
        <div class="table-responsive mb-5 card shadow-sm p-3">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($orders_res)): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td class="fw-bold">LKR <?php echo number_format($order['total'],2); ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $order['status']=='Pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                                    <?= $order['status']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="order-details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="profile.php?delete_order=<?php echo $order['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Permanently delete this order record?')">
                                   <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-light text-center py-4 shadow-sm">No orders found.</div>
    <?php endif; ?>

    <h4 class="section-title">My Prescriptions</h4>
    <?php if(mysqli_num_rows($prescriptions_res) > 0): ?>
        <div class="row">
            <?php while($pre = mysqli_fetch_assoc($prescriptions_res)): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <?php 
                    $file = $pre['file_path'];
                    $ext = pathinfo($file, PATHINFO_EXTENSION);
                    if (!empty($file) && file_exists($file) && in_array(strtolower($ext), ['jpg','jpeg','png'])): ?>
                        <img src="<?= $file ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                            <i class="bi bi-file-earmark-medical text-primary" style="font-size:3rem;"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h6 class="fw-bold"><?= htmlspecialchars($pre['patient_name']); ?></h6>
                        <p class="small text-muted mb-3">Uploaded: <?= date('Y-m-d', strtotime($pre['uploaded_at'])); ?></p>
                        <div class="d-flex gap-2">
                            <a href="prescription-details.php?pre_id=<?= $pre['id'] ?>" class="btn btn-sm btn-primary flex-grow-1">View</a>
                            <a href="profile.php?delete_pre=<?= $pre['id'] ?>" 
                               class="btn btn-sm btn-danger px-3" 
                               onclick="return confirm('Delete this prescription?')">
                               <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-light text-center py-4 shadow-sm">No prescriptions uploaded.</div>
    <?php endif; ?>

</div>

<footer>
    <p class="text-muted mb-0">&copy; <?= date('Y') ?> Siri Medicals. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>