<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}

// if logged in
header("Location: dashboard.php");
exit();