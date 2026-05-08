<?php
// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';
session_start();
require_once 'includes/db.php';

// Make sure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: shop.php");
    exit;
}

// Fetch cart items
$ids = implode(',', array_keys($_SESSION['cart']));
$res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");

$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($res)) {
    $row['quantity'] = $_SESSION['cart'][$row['id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

$delivery_fee = 300;
$grand_total = $total + $delivery_fee;

$orderPlaced = false;
$order_id = "";

if (isset($_POST['checkout'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);

    // Insert order with user_id
    mysqli_query($conn, "
        INSERT INTO orders
        (user_id, customer_name, email, phone, address, total, delivery_fee, payment_method, status, created_at)
        VALUES
        ($user_id, '$name', '$email', '$phone', '$address', $grand_total, $delivery_fee, '$payment', 'Pending', NOW())
    ");

    $order_id = mysqli_insert_id($conn);

    // Insert order items and reduce stock
    foreach ($cart_items as $item) {
        mysqli_query($conn, "
            INSERT INTO order_items(order_id, product_id, quantity, price)
            VALUES ($order_id, {$item['id']}, {$item['quantity']}, {$item['price']})
        ");
        mysqli_query($conn, "
            UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['id']}
        ");
    }

    unset($_SESSION['cart']);
    $orderPlaced = true;

    // Optional: Save last order in session for tracking
    $_SESSION['last_order_id'] = $order_id;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Siri Medicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:"Segoe UI",Arial;
    margin: 0;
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
.navbar .nav-link:hover, .navbar .nav-link.active {
    color: #0d6efd !important;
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
.hero-content { position: relative; z-index: 2; }
.hero h1 { font-size: 48px; font-weight: 800; }
.hero p { font-size: 18px; opacity: 0.9; }

/* Translation Button Container */
.translate-container {
    margin-left: 15px;
    display: flex;
    align-items: center;
}

/* INVOICE */
.invoice-box{
    max-width:820px;
    margin: -50px auto 60px; /* Overlap effect */
    background:#fff;
    padding:30px;
    border-radius: 12px;
    border:1px solid #ddd;
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
    position: relative;
    z-index: 5;
}
.invoice-frame{
    border:2px solid #e5e5e5;
    padding:30px;
}
.invoice-header{text-align:center}
.cross{font-size:32px;color:#16a34a;font-weight:bold}
.name-si{font-size:30px;color:#dc2626;font-weight:bold}
.name-en{font-size:14px;letter-spacing:3px;color:#555}
.invoice-meta{
    display:flex;
    justify-content:space-between;
    margin-top:25px;
    font-size:14px;
}
.invoice-table{
    width:100%;
    margin-top:25px;
    border-collapse:collapse;
}
.invoice-table th{
    background:#fdf2f2;
    padding:10px;
}
.invoice-table td{
    padding:10px;
    border-bottom:1px solid #eee;
}
.invoice-table td:nth-child(2),
.invoice-table td:nth-child(3),
.invoice-table td:nth-child(4){
    text-align:right;
}
.invoice-summary{
    margin-top:25px;
    display:flex;
    justify-content:flex-end;
}
.summary-box{
    width:320px;
}
.summary-box p{
    display:flex;
    justify-content:space-between;
}
.summary-box h4{
    border-top:2px solid #000;
    padding-top:10px;
}
.invoice-footer{
    margin-top:30px;
    text-align:center;
    font-style:italic;
    font-size:13px;
}
#bill-area{page-break-inside: avoid}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Siri Medicals</a>
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link active" href="checkout.php">Checkout</a></li>
                
                <li class="nav-item translate-container">
                    <?php if(function_exists('render_translate_btn')) render_translate_btn(); ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="hero-content container text-center">
        <h1>Checkout</h1>
        <p>Complete your order securely</p>
    </div>
</section>

<div class="container">

<?php if($orderPlaced): ?>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
<div class="toast show text-bg-success border-0">
    <div class="toast-body fw-semibold">
        ✔ Order placed successfully
    </div>
</div>
</div>

<div id="bill-area" class="invoice-box">
<div class="invoice-frame">

<div class="invoice-header">
    <div class="cross">✚</div>
    <div class="name-si">සිරි මෙඩිකල්</div>
    <div class="name-en">SIRI MEDICALS</div>
</div>

<div class="invoice-meta">
    <div>
        <b>Bill To:</b><br>
        <?= htmlspecialchars($name) ?><br>
        <?= htmlspecialchars($phone) ?><br>
        <?= nl2br(htmlspecialchars($address)) ?>
    </div>
    <div class="text-end">
        <b>Invoice No:</b> #<?= $order_id ?><br>
        <b>Date:</b> <?= date("Y-m-d") ?><br>
        <b>Payment:</b> <?= htmlspecialchars($payment) ?>
    </div>
</div>

<table class="invoice-table">
<tr>
    <th>Description</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>
<?php foreach($cart_items as $item): ?>
<tr>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= $item['quantity'] ?></td>
    <td>LKR <?= number_format($item['price'],0) ?></td>
    <td>LKR <?= number_format($item['subtotal'],0) ?></td>
</tr>
<?php endforeach; ?>
</table>

<div class="invoice-summary">
<div class="summary-box">
    <p><span>Subtotal</span><span>LKR <?= number_format($total,0) ?></span></p>
    <p><span>Delivery</span><span>LKR <?= number_format($delivery_fee,0) ?></span></p>
    <h4><span>Grand Total</span><span>LKR <?= number_format($grand_total,0) ?></span></h4>
</div>
</div>

<div class="invoice-footer">
    Thank you for choosing Siri Medicals
</div>


</div>
</div>

<div class="text-center mt-3 mb-5">
<button class="btn btn-success px-4 py-2 me-2" onclick="downloadBill()">📥 Download Invoice</button>

<a href="track-order.php?order_id=<?= $order_id ?>" class="btn btn-primary px-4 py-2">
    🚚 Track Delivery Status
</a>

</div>

<?php else: ?>

<div class="invoice-box">
<h5 class="text-center fw-bold mb-4">Checkout Details</h5>

<form method="POST" class="row g-3">
<div class="col-md-6">
    <label class="form-label small fw-bold">Full Name</label>
    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
</div>
<div class="col-md-6">
    <label class="form-label small fw-bold">Email</label>
    <input type="email" name="email" class="form-control" placeholder="Email" required>
</div>
<div class="col-md-6">
    <label class="form-label small fw-bold">Phone</label>
    <input type="text" name="phone" class="form-control" placeholder="Phone" required>
</div>
<div class="col-md-6">
    <label class="form-label small fw-bold">Payment Method</label>
    <select name="payment" class="form-select" required>
        <option value="">Payment Method</option>
        <option>Cash on Delivery</option>
        <option>Dialog eZ Cash</option>
        <option>Bank Transfer</option>
    </select>
</div>
<div class="col-12">
    <label class="form-label small fw-bold">Delivery Address</label>
    <textarea name="address" class="form-control" rows="3" placeholder="Delivery Address" required></textarea>
</div>
<div class="col-12 text-center py-2">
    <h4 class="fw-bold">Total: LKR <?= number_format($grand_total,0) ?></h4>
</div>
<div class="col-12">
    <button name="checkout" class="btn btn-primary w-100 py-2 fw-bold shadow">Place Order</button>
</div>

</form>
</div>

<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function downloadBill(){
    html2pdf().set({
        margin:[10,10,10,10],
        filename:'Siri_Medicals_Invoice_<?= $order_id ?>.pdf',
        image:{type:'jpeg',quality:0.98},
        html2canvas:{scale:2,scrollY:0},
        jsPDF:{unit:'mm',format:'a4',orientation:'portrait'},
        pagebreak:{mode:['avoid-all','css','legacy']}
    }).from(document.getElementById("bill-area")).save();
}
</script>

</body>
</html>