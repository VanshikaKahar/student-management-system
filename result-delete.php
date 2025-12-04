<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";

if (!isset($_GET['id'])) {
    header("Location: result-list.php");
    exit;
}

$id = $_GET['id'];

// Delete result
$stmt = $conn->prepare("DELETE FROM results WHERE id=?");
$stmt->execute([$id]);

header("Location: result-list.php");
exit;
