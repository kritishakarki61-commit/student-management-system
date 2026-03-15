<?php
include 'db.php'; 

try {
    
    $pdo->exec("DROP TABLE IF EXISTS students");
    $pdo->exec("DROP TABLE IF EXISTS user");

    $pdo->exec("CREATE TABLE user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL
    )");

    $pdo->exec("CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        phone VARCHAR(20),
        dob DATE,
        course_id VARCHAR(50),
        attendance INT DEFAULT 0
    )");

    echo "Database successfully reset! <a href='dashboard.php'>Go to Dashboard</a>";
} catch (PDOException $e) {
    echo "Error resetting database: " . $e->getMessage();
}
?>