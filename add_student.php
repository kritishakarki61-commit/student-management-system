<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO students (student_name, email, phone, dob, course_id, attendance) VALUES (?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['dob'], $_POST['course'], $_POST['attendance']]);
    header("Location: dashboard.php");
}
?>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone">
    <input type="date" name="dob">
    <input type="text" name="course" placeholder="Course ID">
    <input type="number" name="attendance" placeholder="Attendance">
    <button type="submit">Save</button>
</form>