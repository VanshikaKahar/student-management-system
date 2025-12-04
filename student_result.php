<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";

$student_id = $_SESSION['student_id'];

// Fetch student results
$sql = "SELECT * FROM results WHERE student_id = ? ORDER BY result_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$student_id]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate overall percentage
$total_obtained = array_sum(array_column($results, 'marks_obtained'));
$total_marks = array_sum(array_column($results, 'total_marks'));
$percentage = ($total_marks > 0) ? round(($total_obtained / $total_marks) * 100, 2) : 0;
$status = ($percentage >= 40) ? "Pass" : "Fail";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Results</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">My Result Dashboard</h2>

    <div class="alert alert-info text-center">
        <strong>Overall Percentage:</strong> <?= $percentage ?>% | 
        <strong>Status:</strong> <?= $status ?>
    </div>

    <?php if ($results && count($results) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Subject</th>
                        <th>Marks Obtained</th>
                        <th>Total Marks</th>
                        <th>Grade</th>
                        <th>Exam Type</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['subject']) ?></td>
                            <td><?= $row['marks_obtained'] ?></td>
                            <td><?= $row['total_marks'] ?></td>
                            <td><?= htmlspecialchars($row['grade']) ?></td>
                            <td><?= htmlspecialchars($row['exam_type']) ?></td>
                            <td><?= htmlspecialchars($row['result_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">No results available yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
