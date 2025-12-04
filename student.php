<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'Admin') {
    
    include "../DB_connection.php";
    include "data/student.php";
    include "data/grade.php";

    $students = getAllStudents($conn);
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin - Students</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="icon" href="../logo.png">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body>
        <?php include "inc/navbar.php"; ?>

        <div class="container mt-5">
            <a href="student-add.php" class="btn btn-dark">Add New Student</a>

            <!-- Search Form -->
            <form action="student-search.php" method="get" class="mt-3 n-table">
                <div class="input-group mb-3">
                    <input type="text" name="searchKey" class="form-control" placeholder="Search...">
                    <button class="btn btn-primary">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </button>
                </div>
            </form>

            <!-- Alert Messages -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger mt-3 n-table" role="alert">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-info mt-3 n-table" role="alert">
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <!-- Student Table -->
            <?php if ($students && count($students) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered mt-3 n-table">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Username</th>
                                <th>Grade</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; foreach ($students as $student): $i++; ?>
                                <tr>
                                    <th scope="row"><?= $i ?></th>
                                    <td><?= htmlspecialchars($student['student_id']) ?></td>
                                    <td>
                                        <a href="student-view.php?student_id=<?= $student['student_id'] ?>">
                                            <?= htmlspecialchars($student['fname']) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($student['lname']) ?></td>
                                    <td><?= htmlspecialchars($student['username']) ?></td>
                                    <td>
                                        <?php 
                                            $g_temp = getGradeById($student['grade'], $conn);
                                            if ($g_temp != 0) {
                                                echo htmlspecialchars($g_temp['grade_code'].'-'.$g_temp['grade']);
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="student-edit.php?student_id=<?= $student['student_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="student-delete.php?student_id=<?= $student['student_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-3" role="alert">
                    No students found!
                </div>
            <?php endif; ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function(){
                $("#navLinks li:nth-child(3) a").addClass('active');
            });
        </script>
    </body>
    </html>

<?php 
} else {
    header("Location: ../login.php");
    exit;
}
?>
