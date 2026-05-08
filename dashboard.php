<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Fetch summary counts
$product_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM products"))['total'];
$order_count   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders"))['total'];
$pres_count    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM prescriptions"))['total'];
$msg_count     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM contact_messages"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Siri Medicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fb;
    margin:0;
}

/* Sidebar */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 220px;
    height: 100%;
    background: #0d6efd;
    padding-top: 20px;
    color: #fff;
    transition: width 0.3s;
    z-index: 1000;
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
}
.sidebar a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #fff;
    font-weight: 500;
    text-decoration: none;
    margin-bottom: 5px;
    border-radius: 6px;
    transition: 0.2s;
}
.sidebar a i {
    margin-right: 10px;
    font-size: 18px;
}
.sidebar a:hover, .sidebar a.active {
    background: rgba(255,255,255,0.2);
}

/* Top Navbar */
.topbar {
    margin-left: 220px;
    height: 60px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* Main Content */
.main {
    margin-left: 220px;
    padding: 30px;
}

/* Dashboard Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.card-stat {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
    text-align: center;
    border: none;
}
.card-stat:hover {
    transform: translateY(-5px);
}
.card-stat i {
    font-size: 2rem;
    color: #0d6efd;
    margin-bottom: 10px;
    display: block;
}
.card-stat h3 {
    font-size: 1rem;
    margin-bottom: 8px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.card-stat p {
    font-size: 2.2rem;
    font-weight: 800;
    color: #333;
    margin-bottom: 0;
}

/* Table Card Styling */
.section-card {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: none;
    margin-top: 30px;
}

/* Responsive */
@media(max-width:768px){
    .sidebar { width: 60px; }
    .sidebar h2, .sidebar a span { display: none; }
    .topbar, .main { margin-left: 60px; }
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Siri Admin</h2>
    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
    <a href="products.php"><i class="bi bi-box-seam"></i> <span>Products</span></a>
    <a href="orders.php"><i class="bi bi-cart-check"></i> <span>Orders</span></a>
    <a href="prescriptions.php"><i class="bi bi-file-earmark-medical-fill"></i> <span>Prescriptions</span></a>
    <a href="messages.php"><i class="bi bi-envelope-paper"></i> <span>Messages</span></a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
</div>

<div class="topbar">
    <h5 class="mb-0 fw-bold">Dashboard</h5>
    <div class="d-flex align-items-center">
        <span class="me-3 text-muted small">Logged in as <b>Admin</b></span>
        <a href="logout.php" class="btn btn-sm btn-danger px-3 rounded-pill">Logout</a>
    </div>
</div>

<div class="main">
    <h2 class="fw-bold">Welcome Back, Admin!</h2>
    <p class="text-muted">Here is what's happening with your pharmacy today.</p>

    <div class="cards">
        <div class="card-stat">
            <i class="bi bi-box-seam text-primary"></i>
            <h3>Products</h3>
            <p><?= $product_count ?></p>
        </div>
        <div class="card-stat">
            <i class="bi bi-cart-check text-success"></i>
            <h3>Total Orders</h3>
            <p><?= $order_count ?></p>
        </div>
        <div class="card-stat">
            <i class="bi bi-file-earmark-medical text-warning"></i>
            <h3>Prescriptions</h3>
            <p><?= $pres_count ?></p>
        </div>
        <div class="card-stat">
            <i class="bi bi-chat-left-dots text-info"></i>
            <h3>Messages</h3>
            <p><?= $msg_count ?></p>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-lg-7">
            <div class="section-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-bold">Latest Orders</h4>
                    <a href="orders.php" class="btn btn-sm btn-link text-decoration-none p-0">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $latestOrders = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC LIMIT 5");
                            while($o = mysqli_fetch_assoc($latestOrders)):
                            ?>
                            <tr>
                                <td>#<?= $o['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($o['customer_name']) ?></td>
                                <td>LKR <?= number_format($o['total'],0) ?></td>
                                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2"><?= $o['status'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="section-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 fw-bold">Recent Inquiries</h4>
                    <a href="messages.php" class="btn btn-sm btn-link text-decoration-none p-0">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sender</th>
                                <th>Subject</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $latestMsgs = mysqli_query($conn,"SELECT name, subject FROM contact_messages ORDER BY id DESC LIMIT 5");
                            if(mysqli_num_rows($latestMsgs) > 0):
                                while($m = mysqli_fetch_assoc($latestMsgs)):
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= htmlspecialchars($m['name']) ?></div>
                                </td>
                                <td><span class="text-muted small"><?= htmlspecialchars($m['subject']) ?></span></td>
                            </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                                <tr><td colspan="2" class="text-center text-muted py-3">No new messages</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>