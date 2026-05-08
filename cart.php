<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

// Update quantities - LOGIC KEPT EXACTLY SAME
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $id => $quantity){
        if($quantity <= 0){
            unset($_SESSION['cart'][$id]);
        }else{
            $_SESSION['cart'][$id] = $quantity;
        }
    }
}

// Calculate total - LOGIC KEPT EXACTLY SAME
$total = 0;
$cart_items = [];
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while($row = mysqli_fetch_assoc($res)){
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Siri Medicals</title>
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

        /* --- CART SECTION --- */
        .cart-section {
            margin-top: -50px; /* Overlaps hero for modern look */
            margin-bottom: 80px;
            position: relative;
            z-index: 5;
        }

        .cart-card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            border: none;
        }

        .cart-item {
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 0;
            display: flex;
            align-items: center;
        }

        .cart-item:last-child { border-bottom: none; }

        .cart-item img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 12px;
            margin-right: 20px;
            border: 1px solid #eee;
        }

        .cart-item-details { flex: 1; }
        .cart-item-details h5 { margin: 0 0 5px; font-weight: 600; color: #333; }
        .cart-item-details p { margin: 0; color: #777; font-size: 0.95rem; }

        .cart-item-qty input {
            width: 70px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 5px;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
            color: #fff;
        }

        .total-box {
            text-align: right;
            font-size: 1.5rem;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #f8f9fa;
        }

        .empty-cart {
            text-align: center;
            padding: 80px 0;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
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
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item">
                    <a class="nav-link active" href="cart.php">
                        <i class="bi bi-cart3"></i> Cart (<?php echo isset($_SESSION['cart'])?count($_SESSION['cart']):0; ?>)
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="upload-prescription.php">Prescription</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                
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
        <h1>Your Shopping Cart</h1>
        <p>Review and manage your items before checkout</p>
    </div>
</section>

<div class="container cart-section">
    <?php if(!empty($cart_items)): ?>
    <form method="POST">
        <div class="cart-card">
            <?php foreach($cart_items as $item): ?>
            <div class="cart-item">
                <img src="<?= $item['image'] ?? 'uploads/default-product.png' ?>" alt="<?= $item['name'] ?>">
                <div class="cart-item-details">
                    <h5><?= $item['name'] ?></h5>
                    <p class="mb-1">Price: <strong>LKR <?= number_format($item['price'],0) ?></strong></p>
                    <p>Subtotal: <span class="text-primary fw-bold">LKR <?= number_format($item['subtotal'],0) ?></span></p>
                </div>
                <div class="cart-item-qty">
                    <label class="d-block small text-muted mb-1">Quantity</label>
                    <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="0">
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="shop.php" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left"></i> Continue Shopping
                </a>
                <button type="submit" name="update" class="btn btn-gradient">
                    <i class="bi bi-arrow-repeat"></i> Update Cart
                </button>
            </div>

            <div class="total-box">
                <span class="text-muted fs-5">Grand Total:</span> 
                <strong class="text-dark">LKR <?= number_format($total,0) ?></strong>
            </div>

            <div class="text-end mt-4">
                <a href="checkout.php" class="btn btn-gradient btn-lg px-5">
                    <i class="bi bi-credit-card"></i> Proceed to Checkout
                </a>
            </div>
        </div>
    </form>
    <?php else: ?>
    <div class="empty-cart">
        <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
        <h4 class="mt-3">Your cart is empty!</h4>
        <p class="text-muted">Looks like you haven't added any medicine yet.</p>
        <a href="shop.php" class="btn btn-gradient mt-2 px-5 py-2">
            <i class="bi bi-bag-fill me-2"></i> Shop Now
        </a>
    </div>
    <?php endif; ?>
</div>

<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container text-center">
        <p class="small text-secondary mb-0">© <?= date('Y') ?> Siri Medicals. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>