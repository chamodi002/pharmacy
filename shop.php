<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

/* ADD TO CART LOGIC */
if (isset($_POST['add_to_cart'])) {
    $id  = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity']));

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    header("Location: shop.php");
    exit;
}

/* SEARCH & FILTER */
$search   = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM products WHERE 1";
if ($search) $sql .= " AND name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
if ($category) $sql .= " AND category='" . mysqli_real_escape_string($conn, $category) . "'";

$products   = mysqli_query($conn, $sql);
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shop | Siri Medicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Reset browser defaults to remove white space at top */
html, body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fb;
}

/* NAVBAR - Fixed to top with dark transparency */
.navbar {
    background: rgba(0, 0, 0, 0.85) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 2000;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 10px 0;
}

.navbar .nav-link,
.navbar .navbar-brand {
    color: #fff !important;
    font-weight: 500;
}

.navbar .nav-link:hover, .navbar .nav-link.active {
    color: #0d6efd !important;
}

/* HERO SECTION - Starts at 0,0 */
.hero {
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), 
                url('uploads/PixVerse_Image_Effect_prompt_i want to create .jpg') center/cover no-repeat;
    height: 520px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    margin-top: 0;
    padding-top: 60px; /* Offset for the navbar content */
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero h1 {
    font-size: 48px;
    font-weight: 700;
}

.hero p {
    font-size: 18px;
    opacity: 0.9;
}

/* HERO SEARCH BAR */
.hero-search {
    margin-top: 30px;
    background: #fff;
    padding: 8px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.hero-search input {
    border: none;
    flex: 1;
    padding: 12px 20px;
    border-radius: 50px;
    outline: none;
    color: #333;
}

.hero-search select {
    border: none;
    border-left: 1px solid #eee;
    padding: 12px;
    outline: none;
    background: transparent;
    color: #666;
}

.hero-search button {
    background: #0d6efd;
    border: none;
    color: #fff;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
}

.hero-search button:hover {
    background: #0b5ed7;
}

/* PRODUCTS GRID */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    margin-top: 50px;
}

/* PRODUCT CARD */
.product-item {
    background: #fff;
    border-radius: 15px;
    padding: 20px 15px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.product-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.product-item img {
    max-width: 100%;
    height: 160px;
    object-fit: contain;
    margin-bottom: 15px;
}

.product-name {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
    min-height: 40px;
}

.product-price {
    font-weight: 800;
    color: #0d6efd;
    font-size: 18px;
    margin-bottom: 12px;
}

.product-actions input[type=number] {
    width: 55px;
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 4px;
    text-align: center;
}

.product-actions button {
    padding: 6px 15px;
    font-size: 14px;
    border-radius: 20px;
}

/* WhatsApp Float */
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background: #25d366;
    color: #fff;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    z-index: 2000;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    text-decoration: none;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
<div class="container">
    <a class="navbar-brand fw-bold fs-3" href="index.php">Siri Medicals</a>
    <button class="navbar-toggler navbar-dark" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
            <li class="nav-item"><a class="nav-link" href="upload-prescription.php">Prescription</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            <li class="nav-item ms-lg-3">
                <a href="cart.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-cart3"></i> Cart (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)
                </a>
            </li>
        </ul>
    </div>
</div>
</nav>

<section class="hero">
<div class="hero-content container">
    <h1>Your Trusted Online Pharmacy</h1>
    <p>Medicines • Healthcare • Doctor Consultation</p>

    <form method="GET" class="hero-search mx-auto" style="max-width:850px;">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search medicines...">
        
        <select name="category">
            <option value="">All Categories</option>
            <?php 
            mysqli_data_seek($categories, 0);
            while($c=mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['category'] ?>" <?= $category==$c['category']?'selected':'' ?>>
                <?= htmlspecialchars($c['category']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Search</button>
    </form>
</div>
</section>

<div class="container pb-5">
<div class="products-grid">
<?php while($row=mysqli_fetch_assoc($products)): ?>
<div class="product-item">
    <img src="<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
    <div class="product-name"><?= htmlspecialchars($row['name']) ?></div>
    <div class="product-price">LKR <?= number_format($row['price'],0) ?></div>
    <form method="POST" class="d-flex justify-content-center align-items-center gap-2 product-actions">
        <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
        <input type="number" name="quantity" value="1" min="1">
        <button class="btn btn-primary btn-sm" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<?php endwhile; ?>
</div>
</div>

<a href="https://wa.me/94771234567" target="_blank" class="whatsapp-float">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>