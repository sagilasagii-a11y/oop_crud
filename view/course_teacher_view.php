<?php
require_once __DIR__ . "/../classes/Course_Teacher.php";
require_once __DIR__ . "/../classes/Course.php";
require_once __DIR__ . "/../classes/Teacher.php";

$courseTeacher = new CourseTeacher();
$course = new Course();
$teacher = new Teacher();

// Handle form submissions
if (isset($_POST['create'])) {
    $courseTeacher->setData($_POST);
    $courseTeacher->create();
    header("Location: course_teacher_view.php");
    exit;
}

if (isset($_POST['update'])) {
    $courseTeacher->setData($_POST);
    $courseTeacher->update($_POST['id']);
    header("Location: course_teacher_view.php");
    exit;
}

if (isset($_GET['delete'])) {
    $courseTeacher->delete($_GET['delete']);
    header("Location: course_teacher_view.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $courseTeacher->readOne($_GET['edit']);
}

// Read all data
$allAssignments = $courseTeacher->readAll();
$allCourses = $course->readAll();
$allTeachers = $teacher->readAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Teacher Assignments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">

<div class="container">
    <h2 class="mb-4 text-center">Course Teacher Management</h2>

    <!-- Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <?= $editData ? 'Edit Assignment' : 'Add New Assignment' ?>
        </div>
        <div class="card-body">
            <form method="post">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label>Course</label>
                    <select name="course_id" class="form-control" required>
                        <option value="">Select Course</option>
                        <?php foreach ($allCourses as $c): ?>
                            <option value="<?= $c['course_id'] ?>"
                                <?= ($editData && $editData['course_id']==$c['course_id'])?'selected':'' ?>>
                                <?= $c['course_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Teacher</label>
                    <select name="teacher_id" class="form-control" required>
                        <option value="">Select Teacher</option>
                        <?php foreach ($allTeachers as $t): ?>
                            <option value="<?= $t['id'] ?>"
                                <?= ($editData && $editData['teacher_id']==$t['id'])?'selected':'' ?>>
                               <td><?= $t['teacher_name'] ?></td>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit"
                        name="<?= $editData ? 'update' : 'create' ?>"
                        class="btn btn-success">
                    <?= $editData ? 'Update' : 'Create' ?>
                </button>
                <?php if ($editData): ?>
                    <a href="CourseTeacher_view.php" class="btn btn-secondary ms-2">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">All Assignments</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(count($allAssignments) > 0): ?>
                    <?php foreach($allAssignments as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= $a['course_name'] ?></td>
                            <td><?= $a['teacher_name'] ?></td>
                            <td>
                                <a href="?edit=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No assignments found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
