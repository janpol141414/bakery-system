<?php
session_start();
include "config/db.php";

// Optional: simple auth check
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
<title>Customers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3 class="mb-4">👥 Customers</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-warning text-center">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT id, name, email, mobile FROM users ORDER BY id ASC");
                if (mysqli_num_rows($q) > 0) {
                    $count = 1;
                    while ($u = mysqli_fetch_assoc($q)) {
                        echo "<tr class='text-center'>
                                <td>{$count}</td>
                                <td>" . htmlspecialchars($u['name']) . "</td>
                                <td>" . htmlspecialchars($u['email']) . "</td>
                                <td>" . htmlspecialchars($u['mobile']) . "</td>
                              </tr>";
                        $count++;
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No customers found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <a href="dashboard.php" class="btn btn-secondary btn-sm mt-3">← Back to Dashboard</a>
</div>

</body>
</html>