<?php
session_start();
include "config/db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Top Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3>🍰 Top Breads</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-warning">
        <tr>
          <th>Name</th>
          <th>Price</th>
          <th>Description</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Query all breads
        $result = $conn->query("SELECT * FROM breads WHERE is_archived = 0 AND stock > 0");


        if ($result && $result->num_rows > 0) {
            while ($bread = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$bread['name']}</td>
                        <td>₱{$bread['price']}</td>
                        <td>{$bread['description']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>No breads found</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary btn-sm">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
