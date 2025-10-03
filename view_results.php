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

// Get student's exam results with exam details
$stmt = $conn->prepare("
    SELECT r.*, e.title, e.subject 
    FROM results r 
    JOIN exams e ON r.exam_id = e.id 
    WHERE r.student_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - Online Exam System</title>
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

        .result-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1rem;
            padding: 1.5rem;
            color: white;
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

        .score-badge {
            font-size: 1.2rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }

        .score-excellent {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .score-good {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
        }

        .score-needs-improvement {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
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
                <i class="fas fa-chart-line me-3"></i>
                Your Exam Results
            </h1>
            
            <div class="text-center text-white mb-4">
                <h4><i class="fas fa-user-graduate me-2"></i><?php echo htmlspecialchars($student['name']); ?></h4>
                <p class="mb-1"><i class="fas fa-school me-2"></i>Class: <?php echo htmlspecialchars($student['class']); ?></p>
                <p><i class="fas fa-id-card me-2"></i>Roll No: <?php echo htmlspecialchars($student['roll_number']); ?></p>
            </div>

            <?php if ($results->num_rows > 0) { ?>
                <div class="row">
                    <?php while($result = $results->fetch_assoc()) { 
                        $percentage = $result['percentage']; // Use calculated percentage from database
                        $score_class = '';
                        $score_text = '';
                        
                        if ($percentage >= 80) {
                            $score_class = 'score-excellent';
                            $score_text = 'Excellent!';
                        } elseif ($percentage >= 60) {
                            $score_class = 'score-good';
                            $score_text = 'Good!';
                        } else {
                            $score_class = 'score-needs-improvement';
                            $score_text = 'Needs Improvement';
                        }
                    ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="result-card">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5><i class="fas fa-book me-2"></i><?php echo htmlspecialchars($result['title']); ?></h5>
                                        <p class="text-muted mb-1"><?php echo htmlspecialchars($result['subject']); ?></p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo date('M d, Y', strtotime($result['created_at'])); ?>
                                        </p>
                                    </div>
                                    <span class="badge <?php echo $score_class; ?> score-badge">
                                        <?php echo number_format($percentage, 1); ?>%
                                    </span>
                                </div>
                                
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="mb-1">
                                            <i class="fas fa-check-circle text-success"></i>
                                            <strong><?php echo $result['correct_answers']; ?></strong>
                                        </div>
                                        <small class="text-muted">Correct</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-1">
                                            <i class="fas fa-times-circle text-danger"></i>
                                            <strong><?php echo $result['total_questions'] - $result['correct_answers']; ?></strong>
                                        </div>
                                        <small class="text-muted">Wrong</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-1">
                                            <i class="fas fa-list-ol text-info"></i>
                                            <strong><?php echo $result['total_questions']; ?></strong>
                                        </div>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <span class="badge bg-secondary"><?php echo $score_text; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="text-center text-white">
                    <div class="result-card">
                        <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #ffd700; margin-bottom: 1rem;"></i>
                        <h4>No Results Yet</h4>
                        <p class="mb-3">You haven't taken any exams yet. Take your first exam to see results here.</p>
                        <a href="select_subject.php" class="btn btn-custom">
                            <i class="fas fa-play me-2"></i>
                            Take First Exam
                        </a>
                    </div>
                </div>
            <?php } ?>

            <div class="text-center mt-4">
                <a href="dashboard.php" class="btn btn-custom me-3">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Dashboard
                </a>
                <a href="select_subject.php" class="btn btn-custom">
                    <i class="fas fa-plus me-2"></i>
                    Take Another Exam
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>