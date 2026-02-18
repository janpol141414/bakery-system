<?php
session_start();
include 'db_connect.php'; // Make sure this file exists and connects to your DB
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sweet Bakery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #fff8ee; }
    .navbar { background-color: #d89c60 !important; }
    .btn-warning { background-color: #f2b705; border: none; }
    .btn-warning:hover { background-color: #e6a700; }
    .card-hover:hover { transform: scale(1.05); transition: 0.3s; }
    .hero-img { height: 200px; object-fit: cover; border-radius: 12px; }
    .price { color: #d89c60; font-weight: bold; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark px-4 shadow">
  <span class="navbar-brand fw-bold">
    <i class="bi bi-shop"></i> PANatoTanan
  </span>
  <?php if(isset($_SESSION['user'])): ?>
    <a href="logout.php" class="btn btn-dark btn-sm">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  <?php else: ?>
    <a href="login.php" class="btn btn-dark btn-sm">
      <i class="bi bi-box-arrow-in-right"></i> Login
    </a>
  <?php endif; ?>
</nav>

<div class="container mt-4">

<!-- Welcome -->
<div class="row mb-4 align-items-center">
  <div class="col-md-8">
    <div class="card shadow p-4 border-0">
      <h4>Welcome <?php echo isset($_SESSION['user']) ? ', '.htmlspecialchars($_SESSION['user']).'!' : '!'; ?> 🍰</h4>
      <p class="text-muted">Manage your bakery orders and featured products for today.</p>
      <a href="<?php echo isset($_SESSION['user']) ? '#' : 'login.php'; ?>" class="btn btn-warning btn-sm">
        <i class="bi bi-cart"></i> <?php echo isset($_SESSION['user']) ? 'View Orders' : 'Login to Order'; ?>
      </a>
    </div>
  </div>
  <div class="col-md-4">
    <img src="image/bakery.jpg" class="hero-img shadow w-100" alt="Bakery">
  </div>
</div>

<!-- Products Section -->
<h5 class="mb-3">Popular Bakery Items</h5>
<div class="row">

<?php
// Make sure you include your database connection before this
// include('db_connect.php');

$products = $conn->query("SELECT * FROM breads WHERE stock>0 AND is_archived=0");
if($products && $products->num_rows > 0):
    while($p = $products->fetch_assoc()):
?>
<div class="col-md-3 mb-3">
  <div class="card shadow border-0 card-hover">
    <img src="image/<?php echo htmlspecialchars($p['img']); ?>" 
         class="card-img-top" 
         alt="<?php echo htmlspecialchars($p['name']); ?>">
    <div class="card-body text-center">
      <h6><?php echo htmlspecialchars($p['name']); ?></h6>
      <p class="price">₱<?php echo htmlspecialchars($p['price']); ?></p>
      <p class="text-muted">Stock: <?php echo htmlspecialchars($p['stock']); ?></p>

      <?php if(isset($_SESSION['user'])): ?>
        <!-- User is logged in: show order modal button -->
        <button class="btn btn-warning btn-sm order-btn" 
                data-name="<?php echo htmlspecialchars($p['name']); ?>" 
                data-price="<?php echo htmlspecialchars($p['price']); ?>" 
                data-bs-toggle="modal" 
                data-bs-target="#orderModal">
          <i class="bi bi-cart-plus"></i> Order Now
        </button>
      <?php else: ?>
        <!-- User not logged in: redirect to login -->
        <a href="login.php" class="btn btn-warning btn-sm">
          <i class="bi bi-cart-plus"></i> Order Now
        </a>
      <?php endif; ?>

    </div>
  </div>
</div>
<?php 
    endwhile; 
else: 
?>
<p class="text-muted">No products available at the moment.</p>
<?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
