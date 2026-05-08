<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

// ===== DELETE ORDER =====
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM order_items WHERE order_id=$id");
    mysqli_query($conn,"DELETE FROM orders WHERE id=$id");
    header("Location: orders.php");
    exit;
}

// ===== UPDATE ORDER =====
if(isset($_POST['update_delivery'])){
    $id = intval($_POST['order_id']);
    $status = $_POST['status'];
    $rider_name = mysqli_real_escape_string($conn,$_POST['rider_name']);

    mysqli_query($conn,"UPDATE orders SET status='$status', rider_name='$rider_name' WHERE id=$id");
    header("Location: orders.php");
    exit;
}

// ===== SEARCH & FILTER =====
$where = "1";
if(!empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
    $where .= " AND (customer_name LIKE '%$search%' OR phone LIKE '%$search%')";
}
if(!empty($_GET['status'])){
    $status_filter = mysqli_real_escape_string($conn,$_GET['status']);
    $where .= " AND status='$status_filter'";
}

$orders = mysqli_query($conn,"SELECT * FROM orders WHERE $where ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders - Admin | Siri Medicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {font-family:'Segoe UI', sans-serif; background:#f4f7fb;}
.sidebar { position: fixed; left: 0; top: 0; width: 220px; height: 100%; background: #0d6efd; padding-top: 20px; color: #fff; z-index: 1000;}
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; color: #fff; text-decoration: none; font-weight: 500; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .sidebar a i { margin-right: 10px; }
.topbar {margin-left:220px; height:60px; background:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.main {margin-left:220px; padding:20px 30px;}

.table thead th {background:#0d6efd; color:#fff;}
.badge-pending {background:#ffc107; color:#000;}
.badge-out {background:#0dcaf0;}
.badge-delivered {background:#198754;}
.btn-update {background:#0d6efd; color:#fff;}
.btn-delete {background:#dc3545; color:#fff;}
</style>
</head>
<body>

<div class="sidebar">
    <h2 class="text-center mb-4">Siri Admin</h2>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
    <a href="products.php"><i class="bi bi-box-seam"></i> <span>Products</span></a>
    <a href="orders.php"><i class="bi bi-cart-check"></i> <span>Orders</span></a>
    <a href="prescriptions.php"><i class="bi bi-file-earmark-medical-fill"></i> <span>Prescriptions</span></a>
    <a href="messages.php" class="active"><i class="bi bi-envelope-paper"></i> <span>Messages</span></a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
</div>

<div class="topbar">
    <h5 class="mb-0">Orders Management</h5>
    <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
</div>

<div class="main">
<h2 class="mb-4">Customer Orders</h2>

<!-- SEARCH + FILTER -->
<form class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" class="form-control" placeholder="Search by name or phone">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="Pending" <?= (($_GET['status'] ?? '')=='Pending')?'selected':'' ?>>Pending</option>
            <option value="Out for Delivery" <?= (($_GET['status'] ?? '')=='Out for Delivery')?'selected':'' ?>>Out for Delivery</option>
            <option value="Delivered" <?= (($_GET['status'] ?? '')=='Delivered')?'selected':'' ?>>Delivered</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle bg-white">
<thead>
<tr>
    <th>Customer</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Payment</th>
    <th>Total</th>
    <th>Status</th>
    <th>Rider</th>
    <th>Items</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php while($o=mysqli_fetch_assoc($orders)): ?>
<tr>
    <td><?= htmlspecialchars($o['customer_name']) ?></td>
    <td>📞 <?= htmlspecialchars($o['phone']) ?><br>📧 <?= htmlspecialchars($o['email']) ?></td>
    <td><?= nl2br(htmlspecialchars($o['address'])) ?></td>
    <td><?= $o['payment_method'] ?></td>
    <td>LKR <?= number_format($o['total'],0) ?></td>

    <td>
        <?php
        if($o['status']=='Pending') echo "<span class='badge badge-pending'>Pending</span>";
        elseif($o['status']=='Out for Delivery') echo "<span class='badge badge-out'>Out for Delivery</span>";
        else echo "<span class='badge badge-delivered'>Delivered</span>";
        ?>
    </td>

    <td><?= $o['rider_name'] ?: '<span class="text-muted">Not Assigned</span>' ?></td>

    <td>
        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#itemsModal<?= $o['id'] ?>">
            View Items
        </button>

        <!-- ITEMS MODAL -->
        <div class="modal fade" id="itemsModal<?= $o['id'] ?>">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Order Items</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <?php
                $items = mysqli_query($conn,"SELECT p.name, oi.quantity, oi.price 
                                             FROM order_items oi 
                                             JOIN products p ON oi.product_id=p.id 
                                             WHERE oi.order_id=".$o['id']);
                while($it=mysqli_fetch_assoc($items)){
                    echo "<p>{$it['name']} × {$it['quantity']} — LKR ".number_format($it['price'],0)."</p>";
                }
                ?>
              </div>
            </div>
          </div>
        </div>
    </td>

    <td>
        <form method="POST" class="mb-2">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <input type="text" name="rider_name" placeholder="Rider Name" value="<?= $o['rider_name'] ?>" class="form-control form-control-sm mb-1">
            <select name="status" class="form-select form-select-sm mb-1">
                <option value="Pending" <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="Out for Delivery" <?= $o['status']=='Out for Delivery'?'selected':'' ?>>Out for Delivery</option>
                <option value="Delivered" <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
            </select>
            <button type="submit" name="update_delivery" class="btn btn-update btn-sm w-100">Update</button>
        </form>

        <a href="orders.php?delete=<?= $o['id'] ?>" onclick="return confirm('Delete this order?')" class="btn btn-delete btn-sm w-100">
            Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
