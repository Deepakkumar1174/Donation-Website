<?php
session_start();
include 'db.php';

// Role check fix
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Delete function logic
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

$result = $conn->query("SELECT * FROM donations ORDER BY id DESC");
?>
<!-- HTML part remains same as your admin.php -->