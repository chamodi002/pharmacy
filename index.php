<?php

// 1. ADD THIS LINE TO CONNECT TRANSLATION
include 'header_translate.php';session_start();
require_once 'includes/db.php';

// Fetch products (featured products)
$featuredProducts = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC LIMIT 3");

// Define categories and images with URLs
$categories = [
    'Medicines' => 'uploads/pina-messina-kfJkpeI6Lgc-unsplash.jpg',
    'First Aid' => 'uploads/First Aid.avif',
    'Health Devices' => 'uploads/pexels-klaus-nielsen-6303715.jpg',
    'Personal Care' => 'uploads/pexels-shiny-diamond-3762536.jpg',
    'Vitamins & Supplements' => 'uploads/pexels-afterave-essentials-2011504051-29445583.jpg',
    'Cold & Allergy' => 'uploads/pexels-mojpe-4657018.jpg',
    'Baby Care' => 'uploads/Baby Care products.jpg',
    'Elderly Care' => 'uploads/elderly-care.jpg',
    'Medical Supplies' => 'uploads/Medical Supplies.jpg',
    'Herbal Products' => 'uploads/herbal-products.jpg'
];

// ======= REVIEW HANDLING =======
$reviewSuccess = "";
$reviewError = "";

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    if(empty($name) || empty($rating) || empty($comment)) {
        $reviewError = "All fields are required!";
    } else {
        $sql = "INSERT INTO reviews (name, rating, comment, status) 
                VALUES ('$name', '$rating', '$comment', 'Pending')";
        if(mysqli_query($conn, $sql)) {
            $reviewSuccess = "Your review has been submitted and is pending approval!";
        } else {
            $reviewError = "Error submitting review: " . mysqli_error($conn);
        }
    }
}

// Fetch 3 approved reviews
$approvedReviews = mysqli_query($conn, "SELECT * FROM reviews WHERE status='Approved' ORDER BY created_at DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Siri Medicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

/* 1. TRANSPARENT NAVBAR WITH BLUR */
/* DARK TRANSPARENT NAVBAR */
.navbar { 
    /* 0.85 provides a deep dark tint while remaining transparent */
    background: rgba(0, 0, 0, 0.85) !important; 
    
    /* This adds the "frosted glass" look */
    backdrop-filter: blur(12px); 
    -webkit-backdrop-filter: blur(12px); 
    
    /* Smooth transition for when you add scroll effects */
    transition: all 0.4s ease; 
    
    /* A very subtle border to define the edge against the dark hero */
    border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
    z-index: 2000 !important; 
}

/* Ensure Nav Links are crisp white */
.navbar-dark .nav-link {
    color: rgba(255, 255, 255, 0.9) !important;
    font-weight: 500;
}

.navbar-dark .nav-link:hover {
    color: #0d6efd !important; /* Medical Blue on hover */
}
/* 2. POSITION HERO AT THE TOP */
.hero {
    /* No margin-top here because we want the image to start at 0,0 */
    padding-top: 160px !important; /* Extra padding so text clears the navbar */
    padding-bottom: 100px !important;
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                url('uploads/PixVerse_Image_Effect_prompt_i want to create .jpg') center center/cover no-repeat;
    min-height: 550px;
    margin-top: 0;
}

/* Make navbar text pop against the background image */
.navbar-dark .nav-link {
    color: rgba(255,255,255,0.9) !important;
    font-weight: 500;
}

.navbar-brand {
    font-size: 1.5rem;
}

/* Circle Category Images */
.category-circle-row {
    display: flex;
    overflow-x: auto;
    padding: 15px 0;
    gap: 20px;
    scrollbar-width: none; /* Firefox */
}
.category-circle-row::-webkit-scrollbar { display: none; } /* Chrome/Safari */
.category-circle {
    flex: 0 0 auto;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid #ddd;
    transition: transform 0.3s, border-color 0.3s;
    text-align: center;
}
.category-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.category-circle:hover {
    transform: scale(1.1);
    border-color: #0d6efd;
}
.category-label {
    font-size: 12px;
    margin-top: 5px;
    text-align: center;
}

/* Featured products */
.product-card img {
    height: 180px;
    object-fit: cover;
    border-radius: 5px;
}

.section-padding {
    padding: 80px 0;
}

.section-title-small {
    letter-spacing: 2px;
    font-weight: 600;
    font-size: 14px;
}

.section-title {
    font-weight: 700;
}

.about-img-wrapper,
.why-img-wrapper {
    position: relative;
    min-height: 420px;
}

.about-img-main,
.why-img-main {
    position: absolute;
    width: 85%;
    height: 85%;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.about-img-main {
    bottom: 0;
    right: 0;
}

.why-img-main {
    top: 0;
    left: 0;
}

.about-img-small,
.why-img-small {
    position: absolute;
    width: 45%;
    height: 45%;
    object-fit: cover;
    border-radius: 12px;
    border: 6px solid #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.about-img-small {
    top: 0;
    left: 0;
}

.why-img-small {
    bottom: 0;
    right: 0;
}

.feature-box {
    background: #fff;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.feature-box:hover {
    transform: translateY(-5px);
}

.icon-box {
    width: 45px;
    height: 45px;
    background: #0d6efd;
    color: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 10px;
}
.featured-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.featured-title {
    font-weight: 700;
    margin-bottom: 10px;
}

.featured-subtitle {
    color: #6c757d;
    margin-bottom: 40px;
}

.product-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #fff;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

.product-img-wrapper {
    position: relative;
    background: #f1f3f5;
    padding: 15px;
    text-align: center;
}

.product-img-wrapper img {
    height: 170px;
    object-fit: contain;
}

.product-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #0d6efd;
    color: white;
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 20px;
}

.product-name {
    font-weight: 600;
    min-height: 45px;
}

.product-price {
    font-size: 18px;
    font-weight: 700;
    color: #0d6efd;
}

.btn-view {
    border-radius: 30px;
    padding: 6px 18px;
}


/* Reviews */
.review-card {
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 15px;
    height: 100%;
}
.review-card h6 {
    margin-bottom: 5px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" style="background: transparent;">
  <div class="container">
      <a class="navbar-brand fw-bold text-white" href="#">Siri Medicals</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link text-white fw-medium" href="index.php">Home</a></li>
              <li class="nav-item"><a class="nav-link text-white fw-medium" href="shop.php">Shop</a></li>
              <li class="nav-item"><a class="nav-link text-white fw-medium" href="upload-prescription.php">Prescription</a></li>
              <li class="nav-item"><a class="nav-link text-white fw-medium" href="contact.php">Contact</a></li>
           <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link text-white fw-medium" href="profile.php">Profile</a></li>
        <li class="nav-item ms-lg-3"></li>
                <li class="nav-item ms-lg-3">
                    <span class="nav-link text-white">👋 Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-semibold" href="login.php">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item ms-lg-3"><a class="nav-link text-white" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>
            <?php endif; ?>

        </ul>
    </div>
  </div>
</nav>


<!-- HERO -->
<section class="hero text-center" style="
    background: url('uploads/PixVerse_Image_Effect_prompt_i want to create .jpg') center center/cover no-repeat;
    position: relative;
    color: #fff;
    padding: 100px 0;
">
    <!-- Optional overlay for better readability -->
    <div style="
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
    "></div>

    <div class="container position-relative" data-aos="fade-up" style="z-index: 2;">
        <h1 class="fw-bold">Your Trusted Online Pharmacy</h1>
        <p class="lead">Medicines • Healthcare • Doctor Consultation</p>

        <!-- SEARCH BAR -->
        <form class="row g-2 justify-content-center mt-4" action="shop.php" method="GET">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Search medicines...">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach(array_keys($categories) as $cat): ?>
                        <option value="<?= $cat ?>"><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-light w-100">Search</button>
            </div>
        </form>
    </div>
</section>


<!-- PRODUCT CATEGORIES CIRCLES -->
<section class="py-4">
<div class="container">
<div class="category-circle-row" data-aos="fade-up">
<?php foreach($categories as $cat => $img): ?>
<div class="text-center">
    <a href="shop.php?category=<?= urlencode($cat) ?>" class="text-decoration-none text-dark">
        <div class="category-circle">
            <img src="<?= $img ?>" alt="<?= $cat ?>">
        </div>
        <div class="category-label"><?= $cat ?></div>
    </a>
</div>
<?php endforeach; ?>
</div>
</div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- IMAGES -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-img-wrapper">
                    <img src="uploads/premium_photo-1661770294094-06167872e079.avif"
                         class="about-img-main" alt="Siri Medicals">

                    <img src="uploads/Hospital sign Photos - Download Free High-Quality Pictures _ Freepik.jpg"
                         class="about-img-small" alt="Healthcare">
                </div>
            </div>

            <!-- TEXT -->
            <div class="col-lg-6" data-aos="fade-left">
                <h6 class="text-primary section-title-small">ABOUT US</h6>
                <h2 class="section-title mb-4">Your Trusted Online Pharmacy in Sri Lanka</h2>
                <p class="mb-4">
                    Siri Medicals is a reliable online pharmacy dedicated to providing genuine medicines,
                    healthcare essentials, and wellness products across Sri Lanka. We make healthcare
                    convenient, affordable, and accessible right from your home.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6"><i class="bi bi-check-circle-fill text-primary me-2"></i> Licensed Pharmacy</div>
                    <div class="col-sm-6"><i class="bi bi-check-circle-fill text-primary me-2"></i> Islandwide Delivery</div>
                    <div class="col-sm-6"><i class="bi bi-check-circle-fill text-primary me-2"></i> Quality Guaranteed</div>
                    <div class="col-sm-6"><i class="bi bi-check-circle-fill text-primary me-2"></i> 24/7 Support</div>
                </div>

                <a href="contact.php" class="btn btn-primary px-4 py-2">Contact Us</a>
            </div>

        </div>
    </div>
</section>
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- TEXT SIDE -->
            <div class="col-lg-6" data-aos="fade-right">
                <h6 class="text-primary section-title-small">WHY CHOOSE US</h6>
                <h2 class="section-title mb-4">We Care About Your Health & Convenience</h2>
                <p class="mb-5">
                    We bring pharmacy services to your fingertips. From prescription medicines to personal care,
                    Siri Medicals ensures fast delivery, genuine products, and professional customer support.
                </p>

                <div class="row g-4">

                    <div class="col-sm-6">
                        <div class="feature-box">
                            <div class="icon-box"><i class="bi bi-capsule"></i></div>
                            <h6>Genuine Medicines</h6>
                            <small>All products are sourced from trusted pharmaceutical suppliers.</small>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="feature-box">
                            <div class="icon-box"><i class="bi bi-truck"></i></div>
                            <h6>Fast Delivery</h6>
                            <small>Quick and safe delivery right to your doorstep.</small>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="feature-box">
                            <div class="icon-box"><i class="bi bi-person-check"></i></div>
                            <h6>Verified Pharmacists</h6>
                            <small>Professional guidance for safe and proper medicine usage.</small>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="feature-box">
                            <div class="icon-box"><i class="bi bi-shield-check"></i></div>
                            <h6>Secure & Reliable</h6>
                            <small>Your data and transactions are fully protected.</small>
                        </div>
                    </div>

                </div>
            </div>

            <!-- IMAGES SIDE -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="why-img-wrapper">
                    <img src="uploads/Job Opportunities for Pharmacists and Pharmacy Technicians.jpg"
                         class="why-img-main" alt="Pharmacy Service">

                    <img src="uploads/Download premium image of Medical staff wearing gloves to prevent coronavirus contamination about nurse, medicine laboratory, laboratory, physician, and medical hospital 2314817.jpg"
                         class="why-img-small" alt="Medical Staff">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="featured-section">
<div class="container">

    <div class="text-center" data-aos="fade-up">
        <h2 class="featured-title">Featured Products</h2>
        <p class="featured-subtitle">Top healthcare essentials recommended for you</p>
    </div>

    <div class="row g-4 justify-content-center">

    <?php while($p = mysqli_fetch_assoc($featuredProducts)): ?>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
            <div class="card product-card h-100">

                <div class="product-img-wrapper">
                    <span class="product-badge">Popular</span>
                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                </div>

                <div class="card-body text-center">
                    <div class="product-name mb-2"><?= htmlspecialchars($p['name']) ?></div>

                    <div class="product-price">
                        LKR <?= number_format($p['price'], 0) ?>
                    </div>
                </div>

            </div>
        </div>
    <?php endwhile; ?>

    </div>

    <!-- SEE MORE BUTTON -->
    <div class="text-center mt-5" data-aos="fade-up">
        <a href="shop.php" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
            See More Products
        </a>
    </div>

</div>
</section>

<!-- CUSTOMER REVIEWS -->
<section class="py-5 bg-light">
<div class="container">
<h2 class="text-center mb-4" data-aos="fade-up">Customer Reviews</h2>

<?php if($reviewSuccess) echo "<p class='text-success text-center'>$reviewSuccess</p>"; ?>
<?php if($reviewError) echo "<p class='text-danger text-center'>$reviewError</p>"; ?>

<div class="row justify-content-center mb-4">
<div class="col-md-6">
    <form method="post" data-aos="fade-up">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="mb-3">
            <select name="rating" class="form-select" required>
                <option value="">Select Rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
            </select>
        </div>
        <div class="mb-3">
            <textarea name="comment" rows="4" class="form-control" placeholder="Your Review" required></textarea>
        </div>
        <button type="submit" name="submit_review" class="btn btn-primary w-100">Submit Review</button>
    </form>
</div>
</div>

<div class="row g-4 justify-content-center">
<?php if(mysqli_num_rows($approvedReviews) > 0): ?>
    <?php while($r = mysqli_fetch_assoc($approvedReviews)): ?>
        <div class="col-md-4" data-aos="fade-up">
            <div class="review-card shadow-sm">
                <h6><?= htmlspecialchars($r['name']) ?> - <?= $r['rating'] ?>⭐</h6>
                <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
                <small class="text-muted">Posted on <?= $r['created_at'] ?></small>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p class="text-center">No reviews yet. Be the first to review!</p>
<?php endif; ?>
</div>
</div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white pt-5">
  <div class="container">
    <div class="row">

      <!-- ABOUT / LOGO -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold mb-3">Siri Medicals</h5>
        <p>Your trusted pharmacy for all medical needs. Quality medicines & prescription services at your doorstep.</p>
        <img src="uploads/default-user.png" alt="Logo" style="width:100px;">
      </div>

      <!-- QUICK LINKS -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
          <li><a href="shop.php" class="text-white text-decoration-none">Shop</a></li>
          <li><a href="upload-prescription.php" class="text-white text-decoration-none">Upload Prescription</a></li>
          <li><a href="contact.php" class="text-white text-decoration-none">Contact Us</a></li>
        </ul>
      </div>

      <!-- CONTACT INFO -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold mb-3">Contact Us</h5>
        <p><i class="bi bi-geo-alt-fill me-2"></i>123 Main Street, Kandy, Sri Lanka</p>
        <p><i class="bi bi-telephone-fill me-2"></i>+94 76 123 4567</p>
        <p><i class="bi bi-envelope-fill me-2"></i>info@sirimedicals.lk</p>
        <div class="mt-2">
          <a href="#" class="text-white me-2"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-white me-2"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <!-- GOOGLE MAP -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold mb-3">Our Location</h5>
        <div class="ratio ratio-4x3 rounded" style="overflow:hidden;">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.0000000000005!2d80.635!3d7.290!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae45f0c0000000%3A0x0000000000000000!2sKandy%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1690000000000!5m2!1sen!2slk" 
            width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="text-center pt-3 border-top border-secondary mt-4">
      &copy; <?= date('Y') ?> Siri Medicals. All rights reserved.
    </div>
  </div>
</footer>

<!-- BOOTSTRAP ICONS (if not loaded yet) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({duration:900, once:true});</script>

</body>
</html>
