<?php 
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Admin' || !isset($_GET['teacher_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";
include "data/subject.php";
include "data/grade.php";
include "data/section.php";
include "data/class.php";
include "data/teacher.php";

$subjects = getAllSubjects($conn);
$classes  = getAllClasses($conn);

$teacher_id = $_GET['teacher_id'];
$teacher = getTeacherById($teacher_id, $conn);

if (!$teacher) {
    header("Location: teacher.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Teacher</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../logo.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<?php include "inc/navbar.php"; ?>

<div class="container mt-5">
    <a href="teacher.php" class="btn btn-dark">Go Back</a>

    <form method="post" enctype="multipart/form-data" class="shadow p-3 mt-5 form-w" action="req/teacher-edit.php">
        <h3>Edit Teacher</h3><hr>

        <!-- Error / Success messages -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= $_GET['error'] ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= $_GET['success'] ?></div>
        <?php endif; ?>

        <!-- Teacher fields -->
        <div class="mb-3">
            <label class="form-label">First name</label>
            <input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($teacher['fname']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Last name</label>
            <input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($teacher['lname']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($teacher['username']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($teacher['address']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Employee number</label>
            <input type="text" class="form-control" name="employee_number" value="<?= htmlspecialchars($teacher['employee_number']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Date of birth</label>
            <input type="date" class="form-control" name="date_of_birth" value="<?= htmlspecialchars($teacher['date_of_birth']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone number</label>
            <input type="text" class="form-control" name="phone_number" value="<?= htmlspecialchars($teacher['phone_number']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Qualification</label>
            <input type="text" class="form-control" name="qualification" value="<?= htmlspecialchars($teacher['qualification']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="text" class="form-control" name="email_address" value="<?= htmlspecialchars($teacher['email_address']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <input type="radio" name="gender" value="Male" <?= $teacher['gender'] === 'Male' ? 'checked' : '' ?>> Male
            <input type="radio" name="gender" value="Female" <?= $teacher['gender'] === 'Female' ? 'checked' : '' ?>> Female
        </div>

        <input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">

        <!-- Subjects -->
        <div class="mb-3">
            <label class="form-label">Subjects</label>
            <div class="row row-cols-5">
                <?php
                $subject_ids = explode(",", $teacher['subjects']);
                foreach ($subjects as $subject):
                    $checked = in_array($subject['subject_id'], $subject_ids);
                ?>
                <div class="col">
                    <input type="checkbox" name="subjects[]" value="<?= $subject['subject_id'] ?>" <?= $checked ? 'checked' : '' ?>>
                    <?= htmlspecialchars($subject['subject']) ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Classes -->
        <div class="mb-3">
            <label class="form-label">Classes</label>
            <div class="row row-cols-5">
                <?php
                $class_ids = explode(",", $teacher['class']);
                foreach ($classes as $class):
                    $checked = in_array($class['class_id'], $class_ids);
                    $grade = getGradeById($class['grade'], $conn);
                    $section = getSectioById($class['section'], $conn);
                ?>
                <div class="col">
                    <input type="checkbox" name="classes[]" value="<?= $class['class_id'] ?>" <?= $checked ? 'checked' : '' ?>>
                    <?= $grade ? htmlspecialchars($grade['grade_code'].'-'.$grade['grade']) : '' ?>
                    <?= $section ? htmlspecialchars($section['section']) : '' ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Teacher Image -->
        <div class="mb-3">
            <label class="form-label">Update Image</label>
            <input type="file" class="form-control" name="image">
            <?php if (!empty($teacher['image'])): ?>
                <img src="../uploads/teachers/<?= htmlspecialchars($teacher['image']) ?>" width="80" class="mt-2">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
