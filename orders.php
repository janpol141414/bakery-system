<?php
session_start();
include "config/db.php";

// simple auth check
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="table-responsive">
  <h3 class="mb-3">🧺 Orders</h3>

  <table class="table table-bordered table-hover">
    <thead class="table-warning">
      <tr>
        <th>#</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

      if (mysqli_num_rows($q) > 0) {
        while ($row = mysqli_fetch_assoc($q)) {
          echo "
          <tr>
            <td>{$row['id']}</td>
            <td>{$row['customer_name']}</td>
            <td>₱{$row['total']}</td>
            <td>{$row['status']}</td>
            <td>{$row['created_at']}</td>
          </tr>
          ";
        }
      } else {
        echo "<tr><td colspan='5' class='text-center'>No orders yet</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary btn-sm">← Back to Dashboard</a>
</div>

</body>
</html>
