<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";
include "data/student.php";

if (!isset($_GET['id'])) {
    header("Location: result-list.php");
    exit;
}

$id = $_GET['id'];

// Fetch result details
$stmt = $conn->prepare("SELECT * FROM results WHERE id = ?");
$stmt->execute([$id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    header("Location: result-list.php");
    exit;
}

$students = getAllStudents($conn);
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $marks_obtained = $_POST['marks_obtained'];
    $total_marks = $_POST['total_marks'];
    $grade = $_POST['grade'];
    $exam_type = $_POST['exam_type'];

    $sql = "UPDATE results SET student_id=?, subject=?, marks_obtained=?, total_marks=?, grade=?, exam_type=? WHERE id=?";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute([$student_id, $subject, $marks_obtained, $total_marks, $grade, $exam_type, $id])) {
        $message = "Result updated successfully!";
        // Refresh result
        $stmt = $conn->prepare("SELECT * FROM results WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Error updating result!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student Result</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Student Result</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <!-- Select Student -->
        <div class="mb-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-control" required>
                <?php foreach ($students as $student): ?>
                    <option value="<?= $student['student_id'] ?>" <?= $student['student_id'] == $result['student_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($student['fname'].' '.$student['lname'].' ('.$student['username'].')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($result['subject']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Marks Obtained</label>
            <input type="number" name="marks_obtained" class="form-control" value="<?= $result['marks_obtained'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Total Marks</label>
            <input type="number" name="total_marks" class="form-control" value="<?= $result['total_marks'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Grade</label>
            <input type="text" name="grade" class="form-control" value="<?= htmlspecialchars($result['grade']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Exam Type</label>
            <input type="text" name="exam_type" class="form-control" value="<?= htmlspecialchars($result['exam_type']) ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Update Result</button>
        <a href="result-list.php" class="btn btn-secondary">Back to Results</a>
    </form>
</div>
</body>
</html>
