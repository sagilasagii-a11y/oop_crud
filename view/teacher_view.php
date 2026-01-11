<?php
require_once __DIR__ . "/../classes/Teacher.php";

$teacher = new Teacher();

// Handle form submissions
if (isset($_POST['create'])) {
    $teacher->setData($_POST);
    $teacher->create();
    header("Location: teacher_view.php");
    exit;
}

if (isset($_POST['update'])) {
    $teacher->setData($_POST);
    $teacher->update($_POST['id']);
    header("Location: teacher_view.php");
    exit;
}

if (isset($_GET['delete'])) {
    $teacher->delete($_GET['delete']);
    header("Location: teacher_view.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $teacher->readOne($_GET['edit']);
}

// Read all teachers
$allTeachers = $teacher->readAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5 bg-light">

    <div class="container">
        <h2 class="mb-4 text-center">Teacher Application</h2>

        <!-- Create / Update Form -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <?= $editData ? 'Edit Teacher' : 'Add New Teacher' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <input type="text" name="teacher_name" class="form-control" placeholder="Teacher Name" required
                            value="<?= $editData['teacher_name'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required
                            value="<?= $editData['subject'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required
                            value="<?= $editData['email'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="phone" class="form-control" placeholder="Phone" required
                            value="<?= $editData['phone'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <input type="date" name="hire_date" class="form-control"
                            value="<?= $editData['hire_date'] ?? '' ?>">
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

        <!-- Teachers Table -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                All Teachers
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Hire Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($allTeachers) > 0): ?>
                            <?php foreach ($allTeachers as $t): ?>
                                <tr>
                                    <td><?= $t['id'] ?></td>
                                    <td><?= $t['teacher_name'] ?></td>
                                    <td><?= $t['subject'] ?></td>
                                    <td><?= $t['email'] ?></td>
                                    <td><?= $t['phone'] ?></td>
                                    <td><?= $t['hire_date'] ?></td>
                                    <td>
                                        <a href="?edit=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="?delete=<?= $t['id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No teachers found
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