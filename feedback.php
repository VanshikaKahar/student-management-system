<?php
session_start();
if (!isset($_SESSION['student_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['student_id'];
    $feedback_text = trim($_POST['feedback_text']);

    if (!empty($feedback_text)) {
        $stmt = $conn->prepare("INSERT INTO feedback (student_id, feedback_text, created_at) VALUES (?, ?, NOW())");
        if ($stmt->execute([$student_id, $feedback_text])) {
            $message = "Feedback submitted successfully!";
        } else {
            $message = "Error submitting feedback!";
        }
    } else {
        $message = "Feedback cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Feedback</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Submit Feedback</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label for="feedback_text" class="form-label">Your Feedback</label>
            <textarea name="feedback_text" id="feedback_text" rows="5" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Submit Feedback</button>
    </form>
</div>
</body>
</html>
