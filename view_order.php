<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user='$user'");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Your Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3>Your Orders</h3>
  <table class="table table-hover mt-3">
    <thead>
      <tr>
        <th>#</th>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; while($row = mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= $row['product'] ?></td>
        <td>₱<?= $row['price'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['status'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-warning">Back to Dashboard</a>
</div>

</body>
</html>