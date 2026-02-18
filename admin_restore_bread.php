<?php
session_start();
include "config/db.php";

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "UPDATE breads SET is_archived=0 WHERE id=$id");

header("Location: admin_dashboard.php");
exit();
?>
