<?php
session_start();
include "../DB_connection.php";
include "data/student.php";
include "data/grade.php";
include "data/section.php";

// Access control
if (!((isset($_SESSION['admin_id']) && $_SESSION['role'] === 'Admin') ||
      (isset($_SESSION['principal_id']) && $_SESSION['role'] === 'Principal'))) {
    header("Location: ../login.php?error=Access denied");
    exit;
}

// Check student ID
if (!isset($_GET['student_id'])) {
    header("Location: student.php");
    exit;
}

$student_id = $_GET['student_id'];
$student = getStudentById($student_id, $conn);

if (!$student) {
    header("Location: student.php?error=Student not found");
    exit;
}

$grades = getAllGrades($conn);
$sections = getAllSections($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .profile-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #0d6efd;
    }
</style>
</head>
<body>
<div class="container mt-4">
    <h3>Edit Student Info</h3>
    <form action="req/student-edit.php" method="post" enctype="multipart/form-data" class="mt-3">
        <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">

        <!-- Current Image Preview -->
        <div class="mb-3">
            <label class="form-label">Current Photo</label><br>
            <?php
                $imagePath = "../uploads/" . ($student['image'] ?? '');
                if (!empty($student['image']) && file_exists($imagePath)) {
                    echo '<img src="'.htmlspecialchars($imagePath).'" alt="Student Photo" class="profile-img mb-2">';
                } else {
                    echo '<img src="../img/student-'.htmlspecialchars($student['gender']).'.png" alt="No Photo" class="profile-img mb-2">';
                }
            ?>
        </div>

        <!-- Upload New Image -->
        <div class="mb-3">
            <label class="form-label">Change Photo</label>
            <input type="file" name="student_image" class="form-control" accept="image/*">
        </div>

        <!-- Personal Info -->
        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="fname" class="form-control" value="<?= htmlspecialchars($student['fname']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="lname" class="form-control" value="<?= htmlspecialchars($student['lname']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($student['username']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($student['address']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email_address" class="form-control" value="<?= htmlspecialchars($student['email_address']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <input type="radio" name="gender" value="Male" <?= $student['gender'] == 'Male' ? 'checked' : '' ?>> Male
            <input type="radio" name="gender" value="Female" <?= $student['gender'] == 'Female' ? 'checked' : '' ?>> Female
        </div>

        <div class="mb-3">
            <label class="form-label">Grade</label><br>
            <?php foreach ($grades as $g): ?>
                <input type="radio" name="grade" value="<?= $g['grade_id'] ?>" <?= $g['grade_id'] == $student['grade'] ? 'checked' : '' ?>>
                <?= $g['grade_code'] . '-' . $g['grade'] ?>
            <?php endforeach; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Section</label><br>
            <?php foreach ($sections as $s): ?>
                <input type="radio" name="section" value="<?= $s['section_id'] ?>" <?= $s['section_id'] == $student['section'] ? 'checked' : '' ?>>
                <?= $s['section'] ?>
            <?php endforeach; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Parent First Name</label>
            <input type="text" name="parent_fname" class="form-control" value="<?= htmlspecialchars($student['parent_fname']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Parent Last Name</label>
            <input type="text" name="parent_lname" class="form-control" value="<?= htmlspecialchars($student['parent_lname']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Parent Phone</label>
            <input type="text" name="parent_phone_number" class="form-control" value="<?= htmlspecialchars($student['parent_phone_number']) ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="student.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
