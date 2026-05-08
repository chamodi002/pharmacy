<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);
$pre_id = intval($_GET['pre_id'] ?? 0);

// Fetch prescription
$res = mysqli_query($conn, "SELECT * FROM prescriptions WHERE id=$pre_id AND user_id=$user_id");
if(mysqli_num_rows($res) == 0){
    die("Prescription not found.");
}
$pre = mysqli_fetch_assoc($res);

// Fetch associated order if exists
$order = null;
if($pre['order_id']){
    $order_res = mysqli_query($conn, "SELECT * FROM orders WHERE id={$pre['order_id']} AND user_id=$user_id");
    if(mysqli_num_rows($order_res) > 0){
        $order = mysqli_fetch_assoc($order_res);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prescription Details | Siri Medicals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:#f4f7fb;font-family:'Segoe UI',sans-serif;}
.container{max-width:900px;margin:50px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,0.08);}
.card img{max-height:500px; object-fit:contain;}
</style>
</head>
<body>

<div class="container">
    <h3>Prescription Details</h3>
    <hr>

    <!-- Prescription File -->
    <div class="card mb-4">
        <?php 
        $file = $pre['file_path'];
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        if (!empty($file) && file_exists($file)): 
            if(in_array(strtolower($ext), ['jpg','jpeg','png'])): ?>
                <img src="<?= $file ?>" class="card-img-top" alt="Prescription">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center" style="height:400px; background:#eee;">
                    <i class="bi bi-file-earmark-pdf" style="font-size:80px;"></i>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="d-flex align-items-center justify-content-center" style="height:400px; background:#eee;">
                <i class="bi bi-file-earmark" style="font-size:80px;"></i>
            </div>
        <?php endif; ?>
        <div class="card-body">
            <p><strong>Patient Name:</strong> <?= htmlspecialchars($pre['patient_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($pre['patient_email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($pre['patient_phone']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($pre['patient_address']) ?></p>
            <p><strong>Status:</strong> <span class="badge <?= $pre['status']=='Approved' ? 'bg-success' : 'bg-warning' ?>"><?= $pre['status'] ?></span></p>
            <p><strong>Uploaded:</strong> <?= $pre['uploaded_at'] ?></p>
            <a href="<?= $file ?>" target="_blank" class="btn btn-primary">Open File</a>
        </div>
    </div>

    <!-- Associated Order -->
    <?php if($order): ?>
        <h4>Associated Order #<?= $order['id'] ?></h4>
        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price (LKR)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch order items
                $items_res = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$order['id']}");
                while($item = mysqli_fetch_assoc($items_res)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'],2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <p><strong>Total:</strong> <?= number_format($order['total'],2) ?> LKR</p>
    <?php endif; ?>

    <a href="profile.php" class="btn btn-secondary mt-3">Back to Profile</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
