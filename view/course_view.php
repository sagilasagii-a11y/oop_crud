<?php
require_once __DIR__ . "/../classes/course.php";

$course = new Course();

// Handle form submissions
if (isset($_POST['create'])) {
    $course->setData($_POST);
    $course->create();
    header("Location: course_view.php");
    exit;
}

if (isset($_POST['update'])) {
    $course->setData($_POST);
    $course->update($_POST['course_id']);
    header("Location: course_view.php");
    exit;
}

if (isset($_GET['delete'])) {
    $course->delete($_GET['delete']);
    header("Location: course_view.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $course->readOne($_GET['edit']);
}

// Read all courses
$allCourses = $course->readAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">

    <div class="container">
        <h2 class="mb-4 text-center">Course Management</h2>

        <!-- Create / Update Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <?= $editData ? 'Edit Course' : 'Add New Course' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <?php if ($editData): ?>
                        <input type="hidden" name="course_id" value="<?= $editData['course_id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <input type="text" name="course_name" class="form-control" placeholder="Course Name" required
                            value="<?= $editData['course_name'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <textarea name="description" class="form-control"
                            placeholder="Description"><?= $editData['description'] ?? '' ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="date" name="start_date" class="form-control" required
                                value="<?= $editData['start_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="date" name="end_date" class="form-control" required
                                value="<?= $editData['end_date'] ?? '' ?>">
                        </div>
                    </div>

                    <button type="submit" name="<?= $editData ? 'update' : 'create' ?>" class="btn btn-success">
                        <?= $editData ? 'Update' : 'Create' ?>
                    </button>

                    <?php if ($editData): ?>
                        <a href="index.php" class="btn btn-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Course Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                All Courses
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($allCourses) > 0): ?>
                            <?php foreach ($allCourses as $c): ?>
                                <tr>
                                    <td><?= $c['course_id'] ?></td>
                                    <td><?= $c['course_name'] ?></td>
                                    <td><?= $c['description'] ?></td>
                                    <td><?= $c['start_date'] ?></td>
                                    <td><?= $c['end_date'] ?></td>
                                    <td>
                                        <a href="?edit=<?= $c['course_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="?delete=<?= $c['course_id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No courses found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>