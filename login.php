<?php
session_start();
include 'config.php';

// Database connection using config constants
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Enable error reporting for debugging
if (isDevelopment()) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = trim($_POST['student_name']);
    $roll_number = trim($_POST['roll_number']);
    
    // Validate input
    if (empty($student_name) || empty($roll_number)) {
        header("Location: index.php?error=Please fill in all fields");
        exit();
    }
    
    // Check if student exists in database
    $stmt = $conn->prepare("SELECT id, name, roll_number, class FROM students WHERE name = ? AND roll_number = ?");
    $stmt->bind_param("ss", $student_name, $roll_number);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        // Student found, log them in
        $student = $result->fetch_assoc();
        
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        $_SESSION['roll_number'] = $student['roll_number'];
        $_SESSION['student_class'] = $student['class'];
        $_SESSION['login_time'] = time();
        $_SESSION['exam_started'] = false;
        
        // Create exam session record in database
        $stmt2 = $conn->prepare("INSERT INTO exam_sessions (student_id, student_name, roll_number, status) VALUES (?, ?, ?, 'in_progress')");
        if ($stmt2) {
            $stmt2->bind_param("iss", $student['id'], $student['name'], $student['roll_number']);
            $stmt2->execute();
            $_SESSION['session_id'] = $conn->insert_id;
            $stmt2->close();
        }
        
        $stmt->close();
        header("Location: dashboard.php");
        exit();
    } else {
        // Student not found
        $stmt->close();
        header("Location: index.php?error=Invalid student name or roll number. Please check your credentials.");
        exit();
    }
} else {
    // If not POST request, redirect to login page
    header("Location: index.php");
    exit();
}

$conn->close();
?>