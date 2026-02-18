<?php
include "config/db.php";

$error = "";

if (isset($_POST['signup'])) {
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $mobile   = $_POST['mobile'];
  $birthday = $_POST['birthday'];
  $gender   = $_POST['gender'];
  $pass1    = $_POST['password'];
  $pass2    = $_POST['confirm_password'];

  // password check
  if ($pass1 !== $pass2) {
    $error = "Passwords do not match.";
  } else {
    $password = password_hash($pass1, PASSWORD_DEFAULT);

    mysqli_query($conn,
      "INSERT INTO users (name,email,mobile,birthday,gender,password)
       VALUES ('$name','$email','$mobile','$birthday','$gender','$password')"
    );

    header("Location: login.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Signup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
}

.form-control, .form-select{
  border-radius: 30px;
  padding-left: 20px;
}

.btn-custom{
  border-radius: 30px;
  background: #ff9800;
  border: none;
  font-weight: bold;
}

.btn-custom:hover{
  background: #ff6f00;
}

.subtext{
  font-size: 14px;
  opacity: 0.8;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="glass-card p-4 shadow-lg" style="width:440px">
  <h3 class="text-center fw-bold">Create Account</h3>
  <p class="text-center subtext">Freshly baked beginnings start here 🍞</p>

  <!-- ❌ error -->
  <?php if ($error) { ?>
    <div class="alert alert-danger text-center">
      <?= $error ?>
    </div>
  <?php } ?>

  <form method="POST">
    <input class="form-control mb-2" name="name" placeholder="Full Name" required>

    <input class="form-control mb-2" type="email" name="email"
           placeholder="Email Address" required>

    <input class="form-control mb-2" name="mobile"
           placeholder="Mobile Number (09XXXXXXXXX)" required>

    <div class="row">
      <div class="col">
        <input class="form-control mb-2" type="date" name="birthday" required>
      </div>
      <div class="col">
        <select class="form-select mb-2" name="gender" required>
          <option value="">Gender</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>
      </div>
    </div>

    <input class="form-control mb-2" type="password"
           name="password" placeholder="Password" required>

    <input class="form-control mb-3" type="password"
           name="confirm_password" placeholder="Confirm Password" required>

    <button class="btn btn-custom w-100 py-2" name="signup">
      Sign Up
    </button>
  </form>

  <p class="text-center mt-3 subtext">
    Already have an account?
    <a href="login.php" class="fw-bold text-dark">Login</a>
  </p>
</div>

</body>
</html>