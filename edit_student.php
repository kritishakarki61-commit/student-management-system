<?php
session_start();
include 'db.php'; 

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE students SET student_name=?, email=?, phone=?, dob=?, course_id=?, attendance=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'], 
        $_POST['email'], 
        $_POST['phone'], 
        $_POST['dob'], 
        $_POST['course'], 
        $_POST['attendance'], 
        $id
    ]);
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card p-4 mx-auto" style="max-width: 500px;">
        <h2>Edit Student</h2>
        <form method="POST">
            <input type="text" name="name" class="form-control mb-2" value="<?= htmlspecialchars($student['student_name']) ?>" required>
            <input type="email" name="email" class="form-control mb-2" value="<?= htmlspecialchars($student['email']) ?>">
            <input type="text" name="phone" class="form-control mb-2" value="<?= htmlspecialchars($student['phone']) ?>">
            <input type="date" name="dob" class="form-control mb-2" value="<?= $student['dob'] ?>">
            <input type="text" name="course" class="form-control mb-2" value="<?= htmlspecialchars($student['course_id']) ?>">
            <input type="number" name="attendance" class="form-control mb-2" value="<?= $student['attendance'] ?>">
            <button type="submit" class="btn btn-primary w-100">Update Student</button>
        </form>
    </div>
</body>
</html>