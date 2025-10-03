<?php
session_start();
include 'config.php';

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get student details
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Online Exam System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 2rem;
            margin: 2rem 0;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: white;
            margin-bottom: 1rem;
            padding: 2rem;
            text-align: center;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
            color: white;
            text-decoration: none;
        }

        .card-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .text-white {
            color: white !important;
        }

        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            color: white;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .header-title {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: bold;
            text-align: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                Online Exam System
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link">
                    <i class="fas fa-user me-1"></i>
                    Welcome, <?php echo htmlspecialchars($student['name']); ?>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="glass-container">
            <h1 class="header-title">
                <i class="fas fa-tachometer-alt me-3"></i>
                Student Dashboard
            </h1>
            
            <div class="text-center text-white mb-4">
                <h3><i class="fas fa-user-graduate me-2"></i><?php echo htmlspecialchars($student['name']); ?></h3>
                <p class="mb-1"><i class="fas fa-school me-2"></i>Class: <?php echo htmlspecialchars($student['class']); ?></p>
                <p><i class="fas fa-id-card me-2"></i>Roll No: <?php echo htmlspecialchars($student['roll_number']); ?></p>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <a href="select_subject.php" class="dashboard-card d-block">
                        <div class="card-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <h4>Start Exam</h4>
                        <p class="mb-0">Select subject and begin your examination</p>
                    </a>
                </div>
                
                <div class="col-md-6">
                    <a href="view_results.php" class="dashboard-card d-block">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>View Results</h4>
                        <p class="mb-0">Check your previous exam results</p>
                    </a>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-custom me-2">
                    <i class="fas fa-home me-2"></i>
                    Back to Home
                </a>
                <a href="student_manual.php" class="btn btn-custom">
                    <i class="fas fa-question-circle me-2"></i>
                    Help & Manual
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>