<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h3>Sample Student-Exam Assignments</h3>";

// Get first few students and exams
$students_result = $conn->query("SELECT id, name, class FROM students LIMIT 5");
$exams_result = $conn->query("SELECT id, title, class FROM exams LIMIT 3");

$students = [];
$exams = [];

while ($student = $students_result->fetch_assoc()) {
    $students[] = $student;
}

while ($exam = $exams_result->fetch_assoc()) {
    $exams[] = $exam;
}

// Create sample assignments
$assignments = [
    ['student_id' => 1, 'exam_id' => 1, 'status' => 'assigned'],
    ['student_id' => 1, 'exam_id' => 2, 'status' => 'completed'],
    ['student_id' => 2, 'exam_id' => 1, 'status' => 'assigned'],
    ['student_id' => 3, 'exam_id' => 2, 'status' => 'in_progress'],
];

foreach ($assignments as $assignment) {
    $check_stmt = $conn->prepare("SELECT id FROM student_exams WHERE student_id = ? AND exam_id = ?");
    $check_stmt->bind_param("ii", $assignment['student_id'], $assignment['exam_id']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows == 0) {
        $insert_stmt = $conn->prepare("INSERT INTO student_exams (student_id, exam_id, status, assigned_date) VALUES (?, ?, ?, NOW())");
        $insert_stmt->bind_param("iis", $assignment['student_id'], $assignment['exam_id'], $assignment['status']);
        
        if ($insert_stmt->execute()) {
            echo "✅ Assigned exam {$assignment['exam_id']} to student {$assignment['student_id']}<br>";
        } else {
            echo "❌ Error assigning exam {$assignment['exam_id']} to student {$assignment['student_id']}: " . $conn->error . "<br>";
        }
        $insert_stmt->close();
    } else {
        echo "ℹ️ Assignment already exists: Student {$assignment['student_id']} - Exam {$assignment['exam_id']}<br>";
    }
    $check_stmt->close();
}

echo "<br><strong>Sample assignments created!</strong><br>";
echo "<br><a href='students_by_class.php' class='btn btn-primary'>View Students</a>";
echo " <a href='manage_student.php?student_id=1' class='btn btn-success'>Manage Student 1</a>";

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sample Student-Exam Assignments</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: 50px auto;
        }
        .btn { margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">
            <i class="fas fa-database me-2"></i>Sample Student-Exam Assignments
        </h2>
        <div class="setup-results">
            <!-- PHP output appears above -->
        </div>
    </div>
</body>
</html>