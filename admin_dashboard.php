<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM breads");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .card-header {
            background-color: #ffec99;
            font-weight: bold;
        }
        .card-footer {
            background-color: #f1f1f1;
        }
        .btn-custom {
            background-color: #d89c60;
            color: white;
        }
        .btn-custom:hover {
            background-color: #e6a700;
        }
        .table th, .table td {
            text-align: center;
        }
        .table thead {
            background-color: #f7c800;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="text-dark">Admin Dashboard</h3>
        <a href="logout.php" class="btn btn-dark mb-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- Add New Bread Form -->
    <div class="card p-3 mb-4">
        <div class="card-header">
            <h5>Add New Bread</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="admin_add_bread.php">
                <div class="mb-3">
                    <input type="text" name="name" placeholder="Bread Name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <input type="number" name="price" placeholder="Price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <textarea name="description" placeholder="Description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <input type="number" name="stock" placeholder="Stock" class="form-control" required>
                </div>
                <button class="btn btn-custom" type="submit">Add Bread</button>
            </form>
        </div>
    </div>

    <!-- Bread List Table -->
    <div class="card p-3">
        <div class="card-header">
            <h5>Manage Breads</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td>₱<?= number_format($row['price'], 2) ?></td>
                            <td><?= $row['stock'] ?></td>
                            <td>
                                <?= $row['is_archived'] ? '<span class="badge bg-secondary">Archived</span>' : '<span class="badge bg-success">Active</span>' ?>
                            </td>
                            <td>
                                <a href="admin_edit_bread.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                                <?php if (!$row['is_archived']): ?>
                                    <a href="admin_archive_bread.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-archive"></i> Archive</a>
                                <?php else: ?>
                                    <a href="admin_restore_bread.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-arrow-return-left"></i> Restore</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
