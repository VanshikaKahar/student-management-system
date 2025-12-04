<?php 
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

include "../DB_connection.php";
include "data/teacher.php";
include "data/subject.php";
include "data/grade.php";
include "data/class.php";
include "data/section.php";

$teachers = getAllTeachers($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Teachers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../logo.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<?php include "inc/navbar.php"; ?>

<div class="container mt-5">

    <a href="teacher-add.php" class="btn btn-dark mb-3">Add New Teacher</a>

    <form action="teacher-search.php" method="get" class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" name="searchKey" placeholder="Search...">
            <button class="btn btn-primary">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </form>

    <?php if (!empty($teachers)) { ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Username</th>
                        <th>Subjects</th>
                        <th>Class</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i = 0; foreach ($teachers as $teacher): $i++; ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $teacher['teacher_id'] ?></td>
                            <td>
                                <a href="teacher-view.php?teacher_id=<?= $teacher['teacher_id'] ?>">
                                    <?= htmlspecialchars($teacher['fname']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($teacher['lname']) ?></td>
                            <td><?= htmlspecialchars($teacher['username']) ?></td>

                            <td>
                                <?php
                                $subjectsList = '';
                                $subjects = str_split(trim($teacher['subjects']));

                                foreach ($subjects as $subjectId) {
                                    $sub = getSubjectById($subjectId, $conn);
                                    if ($sub) {
                                        $subjectsList .= $sub['subject_code'] . ', ';
                                    }
                                }
                                echo rtrim($subjectsList, ', ');
                                ?>
                            </td>

                            <td>
                                <?php
                                $classList = '';
                                $classes = str_split(trim($teacher['class']));

                                foreach ($classes as $classId) {
                                    $classData = getClassById($classId, $conn);
                                    if ($classData) {
                                        $grade = getGradeById($classData['grade'], $conn);
                                        $section = getSectioById($classData['section'], $conn);

                                        if ($grade && $section) {
                                            $classList .= $grade['grade_code'] . '-' . 
                                                          $grade['grade'] . 
                                                          $section['section'] . ', ';
                                        }
                                    }
                                }
                                echo rtrim($classList, ', ');
                                ?>
                            </td>

                            <td>
                                <a href="teacher-edit.php?teacher_id=<?= $teacher['teacher_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="teacher-delete.php?teacher_id=<?= $teacher['teacher_id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    <?php } else { ?>
        <div class="alert alert-info mt-3 text-center">No teachers found!</div>
    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function(){
        $("#navLinks li:nth-child(2) a").addClass('active');
    });
</script>

</body>
</html>
