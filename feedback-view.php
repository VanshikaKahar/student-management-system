<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";

$student_id = $_SESSION['student_id'];

// Fetch student feedback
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
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Feedback</th>
                    <th>Admin Reply</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php $i = 0; foreach ($feedbacks as $row): $i++; ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($row['feedback_text']) ?></td>
                    <td><?= htmlspecialchars($row['reply'] ?? 'Not replied yet') ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-info text-center">No feedback submitted yet!</div>
    <?php endif; ?>
</div>
</body>
</html>
