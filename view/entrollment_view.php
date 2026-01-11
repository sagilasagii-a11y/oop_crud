<?php
require_once __DIR__ . "/../classes/Entrollment.php";
require_once __DIR__ . "/../classes/Student.php";
require_once __DIR__ . "/../classes/Course.php";

$enrollment = new Enrollment();
$student    = new Student();
$course     = new Course();

// Handle form submissions
if (isset($_POST['create'])) {
    $enrollment->setData($_POST);
    $enrollment->create();
    header("Location: entrollment_view.php");
    exit;
}

if (isset($_POST['update'])) {
    $enrollment->setData($_POST);
    $enrollment->update($_POST['enrollment_id']);
    header("Location: entrollment_view.php");
    exit;
}

if (isset($_GET['delete'])) {
    $enrollment->delete($_GET['delete']);
    header("Location: entrollment_view.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $enrollment->readOne($_GET['edit']);
}

// Read all data
$allEnrollments = $enrollment->readAll();
$allStudents    = $student->readAll();
$allCourses     = $course->readAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">

<div class="container">
    <h2 class="mb-4 text-center">Enrollment Management</h2>

    <!-- Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <?= $editData ? 'Edit Enrollment' : 'Add New Enrollment' ?>
        </div>
        <div class="card-body">
            <form method="post">
                <?php if ($editData): ?>
                    <input type="hidden" name="enrollment_id" value="<?= $editData['enrollment_id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label>Student</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Select Student</option>
                        <?php foreach ($allStudents as $s): ?>
                            <option value="<?= $s['id'] ?>"
                                <?= ($editData && $editData['student_id']==$s['id'])?'selected':'' ?>>
                                <?= $s['first_name'].' '.$s['last_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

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
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">Select Status</option>
                        <?php
                        $statuses = ['enrolled','completed','dropped'];
                        foreach($statuses as $st):
                        ?>
                            <option value="<?= $st ?>"
                                <?= ($editData && $editData['status']==$st)?'selected':'' ?>>
                                <?= ucfirst($st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Enrollment Date</label>
                    <input type="date" name="enrollment_date" class="form-control" required
                           value="<?= $editData['enrollment_date'] ?? '' ?>">
                </div>

                <button type="submit"
                        name="<?= $editData ? 'update' : 'create' ?>"
                        class="btn btn-success">
                    <?= $editData ? 'Update' : 'Create' ?>
                </button>
                <?php if ($editData): ?>
                    <a href="Enrollment_view.php" class="btn btn-secondary ms-2">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">All Enrollments</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Enrollment Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(count($allEnrollments) > 0): ?>
                    <?php foreach($allEnrollments as $e): ?>
                        <tr>
                            <td><?= $e['enrollment_id'] ?></td>
                            <td><?= $e['first_name'].' '.$e['last_name'] ?></td>
                            <td><?= $e['course_name'] ?></td>
                            <td><?= ucfirst($e['status']) ?></td>
                            <td><?= $e['enrollment_date'] ?></td>
                            <td>
                                <a href="?edit=<?= $e['enrollment_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?delete=<?= $e['enrollment_id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No enrollments found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>


