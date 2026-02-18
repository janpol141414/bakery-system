<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}

/* Fetch active breads only */
$breads = mysqli_query($conn, "SELECT * FROM breads WHERE is_archived=0 AND stock>0");

/* Count orders (optional display) */
$orderCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'] ?? 0;

/* Fetch categories */
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM breads WHERE is_archived=0");
$categoryList = [];
while($c = mysqli_fetch_assoc($categories)) $categoryList[] = $c['category'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PANatoTanan Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body { font-family: 'Poppins', sans-serif; background-color: #fff8ee; }
.navbar { background-color: #d89c60 !important; }
.btn-warning { background-color: #f2b705; border: none; transition: 0.3s; }
.btn-warning:hover { background-color: #e6a700; }
.card-hover { transition: 0.3s; border-radius: 12px; overflow: hidden; }
.card-hover:hover { transform: translateY(-5px) scale(1.05); box-shadow: 0 15px 25px rgba(0,0,0,0.2); }
.hero-img { height: 200px; object-fit: cover; border-radius: 12px; }
.price { color: #d89c60; font-weight: bold; }
.search-bar { border-radius: 25px; padding: 8px 15px; }
.filter-select { border-radius: 25px; }
.added { background-color: #28a745 !important; color: #fff !important; }
.badge-counter { font-size: 0.8rem; padding: 0.3em 0.5em; }
</style>
</head>
<body>

<nav class="navbar navbar-dark px-4 shadow d-flex justify-content-between">
  <span class="navbar-brand fw-bold"><i class="bi bi-shop"></i> PANatoTanan</span>
  <div>
    <a href="#" class="btn btn-dark btn-sm position-relative me-2" data-bs-toggle="modal" data-bs-target="#viewOrdersModal">
      <i class="bi bi-cart"></i> Cart
      <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger badge-counter">0</span>
    </a>
    <a href="logout.php" class="btn btn-dark btn-sm">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
</nav>

<div class="container mt-4">

<!-- Welcome -->
<div class="row mb-4 align-items-center">
  <div class="col-md-8">
    <div class="card shadow p-4 border-0">
      <h4>Welcome back, <?php echo $_SESSION['user']; ?>! 🍰</h4>
      <p class="text-muted">Order your favorite breads fresh from the oven.</p>
      <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#viewOrdersModal">
        <i class="bi bi-cart"></i> View Cart
      </button>
    </div>
  </div>
  <div class="col-md-4">
    <img src="image/bakery.jpg" class="hero-img shadow w-100">
  </div>
</div>

<!-- Info Cards -->
<div class="row mb-4">
  <div class="col-md-4">
    <div class="card shadow text-center border-0 p-3">
      <i class="bi bi-basket fs-1 text-warning"></i>
      <h5>Total Orders</h5>
      <p class="text-muted"><?php echo $orderCount; ?> orders placed</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center border-0 p-3">
      <i class="bi bi-cupcake fs-1 text-warning"></i>
      <h5>Available Breads</h5>
      <p class="text-muted"><?php echo mysqli_num_rows($breads); ?> products available</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center border-0 p-3">
      <i class="bi bi-star fs-1 text-warning"></i>
      <h5>Best Seller</h5>
      <p class="text-muted">Fresh Daily Selection</p>
    </div>
  </div>
</div>

<!-- Search & Filter -->
<div class="card shadow border-0 p-3 mb-4">
  <div class="row g-2">
    <div class="col-md-6">
      <input type="text" id="searchInput" class="form-control search-bar" placeholder="🔍 Search bread...">
    </div>
    <div class="col-md-4">
      <select id="categoryFilter" class="form-select filter-select">
        <option value="">All Categories</option>
        <?php foreach($categoryList as $cat): ?>
          <option value="<?php echo strtolower($cat); ?>"><?php echo $cat; ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</div>

<!-- Products -->
<h5 class="mb-3">Available Bakery Items</h5>
<div class="row" id="productContainer">

<?php mysqli_data_seek($breads, 0); ?>
<?php while($p = mysqli_fetch_assoc($breads)): ?>
  <div class="col-md-3 mb-4 product-card"
       data-name="<?php echo strtolower($p['name']); ?>"
       data-category="<?php echo strtolower($p['category']); ?>">

    <div class="card premium-card border-0 shadow-sm h-100 card-hover">
      <div class="position-relative">
        <img src="image/<?php echo htmlspecialchars($p['img']); ?>"
             class="card-img-top"
             style="height:200px; object-fit:cover;">
        <span class="badge bg-warning position-absolute top-0 end-0 m-2">
          <?php echo $p['category']; ?>
        </span>
      </div>

      <div class="card-body text-center">
        <h6 class="fw-semibold"><?php echo $p['name']; ?></h6>
        <p class="price fs-5">₱<?php echo $p['price']; ?></p>
        <small class="text-muted d-block mb-2">Stock: <span class="stock-count"><?php echo $p['stock']; ?></span></small>

        <input type="number" min="1" max="<?php echo $p['stock']; ?>"
               value="1"
               class="form-control form-control-sm product-qty mb-2">

        <button class="btn btn-warning btn-sm w-100 add-to-cart-btn"
                data-name="<?php echo htmlspecialchars($p['name']); ?>"
                data-price="<?php echo $p['price']; ?>">
          <i class="bi bi-cart-plus"></i> Order Now
        </button>

        <div class="added-label mt-2 text-success fw-semibold d-none">
          ✔ Added to cart
        </div>
      </div>
    </div>
  </div>
<?php endwhile; ?>

</div>
</div>

<!-- CART MODAL -->
<div class="modal fade" id="viewOrdersModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="bi bi-receipt"></i> Your Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="cart-body">
            <tr><td colspan="4" class="text-center text-muted">Cart empty</td></tr>
          </tbody>
        </table>

        <label class="fw-bold">Payment Method</label>
        <select id="paymentMethod" class="form-select">
          <option value="">Select payment</option>
          <option>Cash on Pickup</option>
          <option>GCash</option>
          <option>Maya</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success btn-sm" id="payNow">
          <i class="bi bi-cash-coin"></i> Pay Now
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let cart = [];

function updateCart() {
  const tbody = document.getElementById('cart-body');
  const cartCount = document.getElementById('cartCount');
  tbody.innerHTML = '';
  if(cart.length === 0){
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Cart empty</td></tr>';
  } else {
    cart.forEach(i => {
      tbody.innerHTML += `
        <tr>
          <td>${i.name}</td>
          <td>₱${i.price}</td>
          <td>${i.qty}</td>
          <td>₱${(i.price*i.qty).toFixed(2)}</td>
        </tr>`;
    });
  }
  // Update animated cart counter
  const totalQty = cart.reduce((a,b) => a+b.qty,0);
  cartCount.textContent = totalQty;
  cartCount.classList.add('animate__animated', 'animate__bounce');
  setTimeout(()=>cartCount.classList.remove('animate__animated','animate__bounce'),500);
}

// Add to cart
document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
  btn.addEventListener('click', function(){
    const card = this.closest('.card-body');
    const qty = parseInt(card.querySelector('.product-qty').value);
    const name = this.dataset.name;
    const price = parseFloat(this.dataset.price);
    const label = card.querySelector('.added-label');

    if(qty <= 0) return alert("Invalid quantity");

    const existing = cart.find(i => i.name === name);
    if(existing) existing.qty += qty;
    else cart.push({name, price, qty});

    label.classList.remove('d-none');
    this.innerHTML = '<i class="bi bi-check-circle"></i> Added';
    setTimeout(() => {
      this.innerHTML = '<i class="bi bi-cart-plus"></i> Order Now';
    }, 1500);

    updateCart();
  });
});

// Pay Now with real-time stock deduction
document.getElementById('payNow').addEventListener('click', function(){
  if(cart.length === 0) return alert("Cart is empty");
  const method = document.getElementById('paymentMethod').value;
  if(!method) return alert("Select payment method");

  const formData = new FormData();
  formData.append('cart', JSON.stringify(cart));
  formData.append('payment_method', method);

  fetch('add_orders.php',{method:'POST',body:formData})
    .then(res=>res.text())
    .then(res=>{
      alert(res || "Order successful!");
      // Deduct stock in front-end
      cart.forEach(item=>{
        document.querySelectorAll('.product-card').forEach(pc=>{
          if(pc.dataset.name === item.name.toLowerCase()){
            const stockEl = pc.querySelector('.stock-count');
            stockEl.textContent = parseInt(stockEl.textContent) - item.qty;
          }
        });
      });
      cart=[];
      updateCart();
    });
});

// Search
document.getElementById('searchInput').addEventListener('keyup', function(){
  const value = this.value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card => {
    card.style.display = card.dataset.name.includes(value) ? '' : 'none';
  });
});

// Category Filter
document.getElementById('categoryFilter').addEventListener('change', function(){
  const value = this.value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card=>{
    if(!value) card.style.display='';
    else card.style.display = card.dataset.category === value ? '' : 'none';
  });
});
</script>
</body>
</html>
