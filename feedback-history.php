<?php
session_start();
if (!isset($_SESSION['student_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT * FROM feedback WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$student_id]);
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Feedback</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>My Feedback</h2>

    <?php if ($feedbacks && count($feedbacks) > 0): ?>
        <ul class="list-group mt-3">
            <?php foreach ($feedbacks as $fb): ?>
                <li class="list-group-item">
                    <strong>Date:</strong> <?= htmlspecialchars($fb['created_at']) ?><br>
                    <strong>Feedback:</strong> <?= htmlspecialchars($fb['feedback_text']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="alert alert-info">You have not submitted any feedback yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
