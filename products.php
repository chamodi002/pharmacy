<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

$message = "";

/* ========== IMAGE PROCESS FUNCTION ========== */
function processImage($file, $maxWidth = 800, $maxHeight = 800){
    $allowedTypes = ['jpg','jpeg','png','gif'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $maxFileSize = 2*1024*1024;

    if(!in_array($fileExt,$allowedTypes)){
        return ['error'=>"Only JPG, PNG, or GIF images are allowed."];
    }
    if($file['size'] > $maxFileSize){
        return ['error'=>"Image size should not exceed 2MB."];
    }

    if(!is_dir('../uploads')) mkdir('../uploads',0777,true);
    $filename = time() . "_" . uniqid() . "." . $fileExt;
    $filepath = "uploads/" . $filename;

    if(function_exists('imagecreatefromjpeg')){
        list($width,$height) = getimagesize($file['tmp_name']);
        $ratio = min($maxWidth/$width, $maxHeight/$height,1);
        $newWidth = $width*$ratio;
        $newHeight = $height*$ratio;

        switch($fileExt){
            case 'jpg': case 'jpeg': $src=imagecreatefromjpeg($file['tmp_name']); break;
            case 'png': $src=imagecreatefrompng($file['tmp_name']); break;
            case 'gif': $src=imagecreatefromgif($file['tmp_name']); break;
            default: $src=false;
        }

        if($src){
            $dst=imagecreatetruecolor($newWidth,$newHeight);
            imagecopyresampled($dst,$src,0,0,0,0,$newWidth,$newHeight,$width,$height);

            switch($fileExt){
                case 'jpg': case 'jpeg': imagejpeg($dst,"../$filepath",90); break;
                case 'png': imagepng($dst,"../$filepath"); break;
                case 'gif': imagegif($dst,"../$filepath"); break;
            }
            imagedestroy($src); imagedestroy($dst);
        } else {
            move_uploaded_file($file['tmp_name'], "../$filepath");
        }
    } else {
        move_uploaded_file($file['tmp_name'], "../$filepath");
    }

    return ['path'=>$filepath];
}

/* ========== DELETE PRODUCT ========== */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn,"SELECT image FROM products WHERE id=$id");
    if($row=mysqli_fetch_assoc($res)){
        if($row['image'] && file_exists("../".$row['image'])) unlink("../".$row['image']);
    }
    mysqli_query($conn,"DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit;
}

/* ========== UPDATE PRODUCT ========== */
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $imgPath='';
    if(isset($_FILES['image']) && $_FILES['image']['error']===0){
        $result = processImage($_FILES['image']);
        if(isset($result['error'])) $message=$result['error'];
        else $imgPath=$result['path'];
    }

    if(!$message){
        if($imgPath){
            mysqli_query($conn,"UPDATE products SET name='$name', category='$cat', price=$price, stock=$stock, image='$imgPath' WHERE id=$id");
        } else {
            mysqli_query($conn,"UPDATE products SET name='$name', category='$cat', price=$price, stock=$stock WHERE id=$id");
        }
        $message="Product updated successfully!";
    }
}

/* ========== ADD PRODUCT ========== */
if(isset($_POST['add'])){
    $name=$_POST['name'];
    $cat=$_POST['category'];
    $price=$_POST['price'];
    $stock=$_POST['stock'];

    if(isset($_FILES['image']) && $_FILES['image']['error']===0){
        $result=processImage($_FILES['image']);
        if(isset($result['error'])) $message=$result['error'];
        else{
            $filepath=$result['path'];
            mysqli_query($conn,"INSERT INTO products(name,category,price,stock,image)
                                VALUES('$name','$cat',$price,$stock,'$filepath')");
            $message="Product added successfully!";
        }
    } else $message="Please select an image.";
}

$products=mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Products - Admin</title>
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
.product-img {width:60px;height:60px;object-fit:cover;border-radius:6px;}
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
    <h5 class="mb-0">Product Management</h5>
    <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
</div>

<div class="main">

<!-- ADD PRODUCT CARD -->
<div class="card shadow-sm mb-4">
<div class="card-header bg-primary text-white"><b>Add New Product</b></div>
<div class="card-body">
<?php if($message): ?>
<div class="alert alert-info"><?= $message ?></div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Product Name" required></div>
    <div class="col-md-2"><input name="category" class="form-control" placeholder="Category"></div>
    <div class="col-md-2"><input name="price" type="number" step="0.01" class="form-control" placeholder="Price"></div>
    <div class="col-md-2"><input name="stock" type="number" class="form-control" placeholder="Stock"></div>
    <div class="col-md-2"><input name="image" type="file" class="form-control" required></div>
    <div class="col-md-1 d-grid"><button name="add" class="btn btn-success">Add</button></div>
</form>
</div>
</div>

<!-- PRODUCT TABLE -->
<div class="card shadow-sm">
<div class="card-header bg-primary text-white"><b>All Products</b></div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead class="table-primary">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php while($p=mysqli_fetch_assoc($products)): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?php if($p['image']): ?><img src="../<?= $p['image'] ?>" class="product-img"><?php endif; ?></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= htmlspecialchars($p['category']) ?></td>
<td>LKR <?= number_format($p['price'],2) ?></td>
<td><?= $p['stock'] ?></td>
<td style="min-width:220px;">
<form method="POST" enctype="multipart/form-data" class="mb-2">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<input name="name" value="<?= htmlspecialchars($p['name']) ?>" class="form-control form-control-sm mb-1">
<input name="category" value="<?= htmlspecialchars($p['category']) ?>" class="form-control form-control-sm mb-1">
<input name="price" type="number" step="0.01" value="<?= $p['price'] ?>" class="form-control form-control-sm mb-1">
<input name="stock" type="number" value="<?= $p['stock'] ?>" class="form-control form-control-sm mb-1">
<input type="file" name="image" class="form-control form-control-sm mb-1">
<button name="update" class="btn btn-sm btn-primary w-100">Update</button>
</form>

<a href="products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')" class="btn btn-sm btn-danger w-100">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
