<?php
require_once __DIR__ . "/../classes/student.php";

$student = new Student();

// Handle form submissions
if (isset($_POST['create'])) {
    $student->setData($_POST);
    $student->create();
    header("Location: student_view.php");
    exit;
}

if (isset($_POST['update'])) {
    $student->setData($_POST);
    $student->update($_POST['id']);
    header("Location: student_view.php");
    exit;
}

if (isset($_GET['delete'])) {
    $student->delete($_GET['delete']);
    header("Location: student_view.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $editData = $student->readOne($_GET['edit']);
}

// Read all students
$allStudents = $student->readAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5">
    <div class="container">
        <h2 class="mb-4 text-center">Student Application</h2>

        <!-- Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <?= $editData ? 'Edit Student' : 'Add New Student' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php endif; ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" name="first_name" class="form-control" placeholder="First Name" required
                                value="<?= $editData['first_name'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required
                                value="<?= $editData['last_name'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Email" required
                                value="<?= $editData['email'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="phone" class="form-control" placeholder="Phone" required
                                value="<?= $editData['phone'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="address" class="form-control" placeholder="Address" required
                            value="<?= $editData['address'] ?? '' ?>">
                    </div>
                    <button type="submit" name="<?= $editData ? 'update' : 'create' ?>" class="btn btn-success">
                        <?= $editData ? 'Update' : 'Create' ?>
                    </button>
                    <?php if ($editData): ?>
                        <a href="student_list.php" class="btn btn-secondary ms-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">All Students</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($allStudents): ?>
                            <?php foreach ($allStudents as $s): ?>
                                <tr>
                                    <td><?= $s['id'] ?></td>
                                    <td><?= $s['first_name'] ?></td>
                                    <td><?= $s['last_name'] ?></td>
                                    <td><?= $s['email'] ?></td>
                                    <td><?= $s['phone'] ?></td>
                                    <td><?= $s['address'] ?></td>
                                    <td>
                                        <a href="?edit=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No students found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>