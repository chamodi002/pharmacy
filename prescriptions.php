<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// ===== APPROVE / REJECT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    if (isset($_POST['approve'])) $status = 'Approved';
    if (isset($_POST['reject'])) $status = 'Rejected';
    if (isset($_POST['delete'])) {
        // Delete file from server
        $file = mysqli_fetch_assoc(mysqli_query($conn, "SELECT file_path FROM prescriptions WHERE id=$id"))['file_path'];
        if($file && file_exists("../$file")) unlink("../$file");
        // Delete record
        mysqli_query($conn, "DELETE FROM prescriptions WHERE id=$id");
        header("Location: prescriptions.php");
        exit;
    }

    if(isset($status)){
        mysqli_query($conn, "UPDATE prescriptions SET status='$status' WHERE id=$id");
        header("Location: prescriptions.php");
        exit;
    }
}

// ===== SEARCH & FILTER =====
$where = "1";
if(!empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
    $where .= " AND (patient_name LIKE '%$search%' OR patient_phone LIKE '%$search%')";
}
if(!empty($_GET['status'])){
    $status_filter = mysqli_real_escape_string($conn,$_GET['status']);
    $where .= " AND status='$status_filter'";
}

// ===== PAGINATION =====
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page-1) * $limit;

$pres = mysqli_query($conn, "SELECT * FROM prescriptions WHERE $where ORDER BY id DESC LIMIT $limit OFFSET $offset");

$totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM prescriptions WHERE $where");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalPages = ceil($totalRow['total'] / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Prescriptions - Admin | Siri Medicals</title>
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

.badge-Pending {background:#ffc107; color:#000;}
.badge-Approved {background:#198754;}
.badge-Rejected {background:#dc3545;}

.img-zoom {cursor: zoom-in; transition:0.3s;}
.img-zoom:hover {transform: scale(1.2);}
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

<!-- Topbar -->
<div class="topbar">
    <h5 class="mb-0">Prescription Management</h5>
    <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
</div>

<div class="main">
<h2 class="mb-4">Uploaded Prescriptions</h2>

<!-- SEARCH + FILTER -->
<form class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" class="form-control" placeholder="Search by patient name or phone">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="Pending" <?= (($_GET['status'] ?? '')=='Pending')?'selected':'' ?>>Pending</option>
            <option value="Approved" <?= (($_GET['status'] ?? '')=='Approved')?'selected':'' ?>>Approved</option>
            <option value="Rejected" <?= (($_GET['status'] ?? '')=='Rejected')?'selected':'' ?>>Rejected</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle bg-white">
<thead class="table-primary">
<tr>
    <th>Patient</th>
    <th>Contact</th>
    <th>Address</th>
    <th>Uploaded</th>
    <th>Status</th>
    <th>Prescription</th>
    <th>Extracted Medicines</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php while($p=mysqli_fetch_assoc($pres)): ?>
<tr>
    <td><?= htmlspecialchars($p['patient_name']) ?></td>
    <td>
        📞 <?= htmlspecialchars($p['patient_phone']) ?><br>
        📧 <?= htmlspecialchars($p['patient_email']) ?>
    </td>
    <td><?= nl2br(htmlspecialchars($p['patient_address'])) ?></td>
    <td><?= $p['created_at'] ?></td>
    <td>
        <span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span>
    </td>
    <td>
        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#imgModal<?= $p['id'] ?>">
            View
        </button>
        <a href="../<?= $p['file_path'] ?>" download class="btn btn-sm btn-secondary mt-1">Download</a>
    </td>
    <td>
        <!-- Placeholder: Replace with AI-extracted medicines in future -->
        <ul class="mb-0">
            <li>Paracetamol</li>
            <li>Amoxicillin</li>
        </ul>
    </td>
    <td style="min-width:160px;">
        <?php if($p['status']=='Pending'): ?>
        <form method="POST" class="d-flex gap-1 flex-column">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button name="approve" class="btn btn-success btn-sm w-100">Approve</button>
            <button name="reject" class="btn btn-danger btn-sm w-100">Reject</button>
            <button name="delete" class="btn btn-danger btn-sm w-100">Delete</button>
        </form>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button name="delete" class="btn btn-danger btn-sm w-100 mt-1">Delete</button>
            </form>
        <?php endif; ?>
    </td>
</tr>

<!-- IMAGE MODAL -->
<div class="modal fade" id="imgModal<?= $p['id'] ?>">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Prescription Preview</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img src="../<?= $p['file_path'] ?>" class="img-fluid img-zoom rounded">
      </div>
    </div>
  </div>
</div>

<?php endwhile; ?>

</tbody>
</table>
</div>

<!-- PAGINATION -->
<?php if($totalPages > 1): ?>
<nav class="mt-4">
<ul class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<li class="page-item <?= $i==$page?'active':'' ?>">
<a class="page-link" href="?page=<?= $i ?>&search=<?= $_GET['search'] ?? '' ?>&status=<?= $_GET['status'] ?? '' ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>
</ul>
</nav>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
