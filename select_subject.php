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

// Get available assigned exams for the student
$current_time = date('Y-m-d H:i:s');
$stmt = $conn->prepare("
    SELECT e.*, se.assigned_date, se.status as assignment_status, 
           (SELECT COUNT(*) FROM questions q WHERE q.subject = e.subject AND q.class = e.class) as available_questions,
           (SELECT COUNT(*) FROM results r WHERE r.student_id = ? AND r.exam_id = e.id) as attempt_count
    FROM exams e 
    JOIN student_exams se ON e.id = se.exam_id
    WHERE se.student_id = ?
      AND e.status = 'active' 
      AND e.start_date <= ? 
      AND e.end_date >= ?
      AND se.status IN ('assigned', 'in_progress')
      AND (SELECT COUNT(*) FROM questions q WHERE q.subject = e.subject AND q.class = e.class) >= e.total_questions
    ORDER BY e.created_at DESC
");
$stmt->bind_param("iiss", $student_id, $student_id, $current_time, $current_time);
$stmt->execute();
$exams = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Subject - Online Exam System</title>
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

        .subject-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: white;
            margin-bottom: 1rem;
            padding: 1.5rem;
        }

        .subject-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
            color: white;
            text-decoration: none;
        }

        .subject-icon {
            font-size: 3rem;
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
                <i class="fas fa-book-open me-3"></i>
                Select Subject for Exam
            </h1>
            
            <div class="text-center text-white mb-4">
                <h4><i class="fas fa-user-graduate me-2"></i><?php echo htmlspecialchars($student['name']); ?></h4>
                <p class="mb-1"><i class="fas fa-school me-2"></i>Class: <?php echo htmlspecialchars($student['class']); ?></p>
                <p><i class="fas fa-id-card me-2"></i>Roll No: <?php echo htmlspecialchars($student['roll_number']); ?></p>
            </div>

            <div class="row">
                <?php 
                $subject_icons = [
                    'Computer Science' => 'fas fa-laptop-code',
                    'Mathematics' => 'fas fa-calculator',
                    'Science' => 'fas fa-flask',
                    'English' => 'fas fa-book',
                    'Social Studies' => 'fas fa-globe-asia'
                ];
                
                if ($exams->num_rows > 0) {
                    while($exam = $exams->fetch_assoc()) { 
                        $icon = $subject_icons[$exam['subject']] ?? 'fas fa-book';
                ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="instructions.php?exam_id=<?php echo $exam['id']; ?>&subject=<?php echo urlencode($exam['subject']); ?>" class="subject-card d-block">
                            <div class="text-center">
                                <div class="subject-icon">
                                    <i class="<?php echo $icon; ?>"></i>
                                </div>
                                <h4><?php echo htmlspecialchars($exam['title']); ?></h4>
                                <p class="mb-2"><strong><?php echo htmlspecialchars($exam['subject']); ?></strong></p>
                            </div>
                            <div class="row text-center small">
                                <div class="col-4">
                                    <i class="fas fa-clock"></i><br>
                                    <?php echo $exam['duration_minutes']; ?> min
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-question-circle"></i><br>
                                    <?php echo $exam['total_questions']; ?> Q
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-calendar-times"></i><br>
                                    <?php echo date('M d', strtotime($exam['end_date'])); ?>
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <?php if ($exam['attempt_count'] > 0): ?>
                                    <span class="badge bg-warning">Attempted</span>
                                <?php elseif ($exam['assignment_status'] == 'in_progress'): ?>
                                    <span class="badge bg-info">Continue</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Start Exam</span>
                                <?php endif; ?>
                                <br><small class="text-muted">Assigned: <?php echo date('M d', strtotime($exam['assigned_date'])); ?></small>
                            </div>
                        </a>
                    </div>
                <?php 
                    }
                } else {
                    echo '<div class="col-12 text-center text-white">';
                    echo '<div class="subject-card">';
                    echo '<h4><i class="fas fa-exclamation-triangle me-2"></i>No Exams Available</h4>';
                    echo '<p class="mb-3">No active exams are currently available for your class.</p>';
                    echo '<p class="text-muted">Please check back later or contact your teacher.</p>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-custom">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Login
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>