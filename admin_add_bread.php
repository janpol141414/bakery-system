<?php
session_start();
include "config/db.php";

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];
$stock = $_POST['stock'];

/* default image */
$img = "default.jpg";

mysqli_query($conn, "INSERT INTO breads (name, price, description, stock, img, is_archived)
VALUES ('$name','$price','$description','$stock','$img',0)");

header("Location: admin_dashboard.php");
exit();
?>
