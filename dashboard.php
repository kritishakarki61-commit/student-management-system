<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db.php';
$students = $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .sidebar { background: #212529; color: white; min-height: 100vh; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .table thead { background: #f8f9fa; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .status-pill { padding: 5px 12px; border-radius: 20px; font-weight: 600; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
        <a href="add_student.php" class="btn btn-primary shadow-sm">+ New Student</a>
    </div>

    <div class="card p-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Student Name</th><th>Email</th><th>Course</th><th>Attendance</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><div class="fw-bold"><?= htmlspecialchars($s['student_name']) ?></div></td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($s['course_id']) ?></span></td>
                    <td>
                        <div class="status-pill <?= $s['attendance'] > 75 ? 'bg-success text-white' : 'bg-warning text-dark' ?>">
                            <?= $s['attendance'] ?>%
                        </div>
                    </td>
                    <td>
                        <a href="edit_student.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>