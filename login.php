<?php
session_start();
include "config/db.php";

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $pass = $_POST['password'];

  $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $user = mysqli_fetch_assoc($q);

  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user'] = $user['name'];
    $_SESSION['role'] = $user['role'];

if($user['role'] == 'admin'){
    header("Location: admin_dashboard.php");
    exit();
}else{
    header("Location: dashboard.php");
    exit();
}

    exit();
  } else {
    $error = "Freshly baked account not found. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bakery Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background: linear-gradient(135deg, #f6d365, #fda085);
  font-family: 'Poppins', sans-serif;
}

.glass-card{
  background: rgba(255,255,255,0.25);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  border: 1px solid rgba(255,255,255,0.3);
  width: 420px;
}

.form-control{
  border-radius: 30px;
  padding-left: 20px;
}

.btn-custom{
  border-radius: 30px;
  background: #ff9800;
  border: none;
  font-weight: bold;
  transition: 0.3s;
}

.btn-custom:hover{
  background: #ff6f00;
  transform: scale(1.03);
}

.subtext{
  font-size: 14px;
  opacity: 0.8;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="glass-card p-4 shadow-lg">
  <h3 class="text-center fw-bold">
    <i class="bi bi-shop"></i> Bakery Login
  </h3>

  <p class="text-center subtext">
    Welcome back! Your freshly baked journey continues here!
  </p>

  <!-- ❌ Error message -->
  <?php if (isset($error)) { ?>
    <div class="alert alert-danger text-center">
      <?php echo $error; ?>
    </div>
  <?php } ?>

  <form method="POST">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <button class="btn btn-custom w-100 py-2" name="login">
      <i class="bi bi-box-arrow-in-right"></i> Login
    </button>
  </form>

  <p class="text-center mt-3 subtext">
    No account yet?
    <a href="signup.php" class="fw-bold text-dark">Create one</a>
  </p>
</div>

</body>
</html>