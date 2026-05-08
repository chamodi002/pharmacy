<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

// 1. Authentication Check
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

// 2. Fetch User Info for the Hero Section
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($user_res);

// Determine Profile Picture
$profile_pic = 'uploads/person.png';
if (!empty($user['profile_pic']) && file_exists('uploads/' . $user['profile_pic'])) {
    $profile_pic = 'uploads/' . $user['profile_pic'];
}

// 3. Get Order ID and Validate Ownership
if(!isset($_GET['order_id'])){
    die("<div style='text-align:center;padding:50px;font-family:sans-serif;'><h3>Order not found.</h3><a href='profile.php'>Back to Profile</a></div>");
}

$order_id = intval($_GET['order_id']);
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id AND user_id=$user_id");
$order = mysqli_fetch_assoc($order_query);

if(!$order){
    die("<div style='text-align:center;padding:50px;font-family:sans-serif;'><h3>Order not found or access denied.</h3><a href='profile.php'>Back to Profile</a></div>");
}

// 4. Fetch Order Items with Product Details
$items_res = mysqli_query($conn, "
    SELECT oi.*, p.name, p.image 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id=$order_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order <?= $order_id ?> | Siri Medicals</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#eef2f7; font-family:'Segoe UI', sans-serif; color: #333; }

        /* HERO SECTION */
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

        /* UI COMPONENTS */
        .section-title {
            font-weight:700;
            font-size:18px;
            margin-bottom:15px;
            color:#007bff;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .details-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            background: #fff;
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        /* TABLE STYLING */
        .table thead { background: #f8f9fa; border-bottom: 2px solid #eef2f7; }
        .table th { font-weight: 600; font-size: 12px; color: #6c757d; border:none; padding: 15px; }
        
        .product-img {
            height: 60px; 
            width: 60px; 
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            background: #fff;
        }

        .img-placeholder {
            height: 60px; 
            width: 60px; 
            border-radius: 10px;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #007bff;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .grand-total-box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 6px solid #007bff;
        }

        /* Nav Button Styling */
        .btn-nav-profile {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #fff;
            transition: 0.3s;
        }
        .btn-nav-profile:hover {
            background: #fff;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="profile-hero">
    <img src="<?= htmlspecialchars($profile_pic); ?>" alt="Profile Picture">
    <h2>Order <?= $order_id ?> Details</h2>
    <p><i class="bi bi-calendar-check"></i> Placed on: <?= date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
    <div class="mt-3">
        <a href="profile.php" class="btn btn-nav-profile btn-sm rounded-pill px-4 me-2">
            <i class="bi bi-person-circle me-1"></i> My Profile
        </a>
        <a href="track-order.php?order_id=<?= $order_id ?>" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-truck me-1"></i> Track Order
        </a>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        
        <div class="col-lg-4">
            <span class="section-title">Delivery Info</span>
            <div class="details-card p-4">
                <label class="text-muted small fw-bold mb-1">CURRENT STATUS</label>
                <div class="mb-4">
                    <span class="badge status-badge <?= ($order['status']=='Delivered' || $order['status']=='Completed') ? 'bg-success' : 'bg-primary' ?>">
                        <i class="bi bi-info-circle me-1"></i> <?= htmlspecialchars($order['status']); ?>
                    </span>
                </div>

                <p class="mb-2"><strong>Payment Method:</strong><br> <?= htmlspecialchars($order['payment_method']); ?></p>
                <hr class="my-3">
                <label class="text-muted small fw-bold mb-1">SHIPPING ADDRESS</label>
                <p class="text-secondary mb-0"><?= nl2br(htmlspecialchars($order['address'])); ?></p>
            </div>
        </div>

        <div class="col-lg-8">
            <span class="section-title">Items Ordered</span>
            <div class="details-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Product Details</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = mysqli_fetch_assoc($items_res)): 
                                $subtotal = $item['quantity'] * $item['price'];
                                $img_path = "uploads/" . $item['image'];
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center py-2">
                                        <?php if (!empty($item['image']) && file_exists($img_path)): ?>
                                            <img src="<?= $img_path ?>" class="product-img me-3" alt="Product">
                                        <?php else: ?>
                                            <div class="img-placeholder me-3">
                                                <i class="bi bi-capsule-pill fs-3"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <span class="fw-bold d-block text-dark"><?= htmlspecialchars($item['name']); ?></span>
                                            <small class="text-muted">Item ID: <?= $item['product_id'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center fw-bold">x<?= $item['quantity']; ?></td>
                                <td class="text-end text-muted">LKR <?= number_format($item['price'], 2); ?></td>
                                <td class="text-end pe-4 fw-bold text-primary">LKR <?= number_format($subtotal, 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grand-total-box d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-0 fw-bold">TOTAL AMOUNT</p>
                    <span class="text-secondary small italic">Inclusive of all taxes</span>
                </div>
                <div class="text-end">
                    <h2 class="text-primary fw-bold mb-0">LKR <?= number_format($order['total'], 2); ?></h2>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted small">Need help? Contact Siri Medicals Support.</p>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>