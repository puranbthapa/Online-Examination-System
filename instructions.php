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

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php?error=Please login first");
    exit();
}

// Get exam details from URL parameter
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : null;
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'Computer Science';

// Get student details
$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Get exam details if exam_id is provided
$exam = null;
if ($exam_id) {
    $stmt = $conn->prepare("SELECT * FROM exams WHERE id = ? AND class = ? AND status = 'active'");
    $stmt->bind_param("is", $exam_id, $student['class']);
    $stmt->execute();
    $exam_result = $stmt->get_result();
    if ($exam_result->num_rows > 0) {
        $exam = $exam_result->fetch_assoc();
        $subject = $exam['subject'];
    }
}

// Store exam details in session
$_SESSION['exam_subject'] = $subject;
$_SESSION['exam_id'] = $exam_id;
if ($exam) {
    $_SESSION['exam_duration'] = $exam['duration_minutes'] * 60; // Convert to seconds
    $_SESSION['exam_total_questions'] = $exam['total_questions'];
    $_SESSION['exam_title'] = $exam['title'];
}

// Check if exam is already completed
if (isset($_SESSION['exam_completed']) && $_SESSION['exam_completed']) {
    header("Location: results.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Instructions - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="instructions-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="instructions-card fade-in">
                        <div class="text-center mb-4">
                            <i class="fas fa-clipboard-list" style="font-size: 4rem; color: var(--primary-color);"></i>
                            <h2 class="mt-3 mb-2 text-gradient">Examination Instructions</h2>
                            <p class="text-muted">Please read all instructions carefully before starting your exam</p>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-graduate text-primary mb-2" style="font-size: 2rem;"></i>
                                        <h5>Student Information</h5>
                                        <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
                                        <p class="mb-0"><strong>Roll Number:</strong> <?php echo htmlspecialchars($student['roll_number']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body text-center">
                                        <i class="fas fa-book text-success mb-2" style="font-size: 2rem;"></i>
                                        <h5>Exam Details</h5>
                                        <?php if ($exam): ?>
                                            <p class="mb-1"><strong>Title:</strong> <?php echo htmlspecialchars($exam['title']); ?></p>
                                            <p class="mb-1"><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                                            <p class="mb-1"><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
                                            <p class="mb-0"><strong>Questions:</strong> <?php echo $exam['total_questions']; ?></p>
                                        <?php else: ?>
                                            <p class="mb-1"><strong>Subject:</strong> <?php echo htmlspecialchars($subject); ?></p>
                                            <p class="mb-1"><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
                                            <p class="mb-0"><strong>Type:</strong> Multiple Choice Questions</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-clock text-warning" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2">Duration</h5>
                                    <p class="mb-0 fw-bold text-warning">
                                        <?php echo $exam ? $exam['duration_minutes'] : 20; ?> Minutes
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-question-circle text-info" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2">Questions</h5>
                                    <p class="mb-0 fw-bold text-info">10 MCQs</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-star text-primary" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2">Total Marks</h5>
                                    <p class="mb-0 fw-bold text-primary">10 Marks</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3 bg-light rounded">
                                    <i class="fas fa-plus text-success" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2">Marking</h5>
                                    <p class="mb-0 fw-bold text-success">+1 Each</p>
                                </div>
                            </div>
                        </div>
                        
                        <h4 class="mb-3 text-primary">
                            <i class="fas fa-exclamation-triangle me-2"></i>Important Instructions
                        </h4>
                        
                        <div class="instruction-item slide-in-left">
                            <i class="instruction-icon fas fa-clock"></i>
                            <strong>Time Management:</strong> You have exactly <?php echo $exam ? $exam['duration_minutes'] : 20; ?> minutes to complete all <?php echo $exam ? $exam['total_questions'] : 10; ?> questions. 
                            The timer will be visible throughout the exam and will automatically submit your answers when time expires.
                        </div>
                        
                        <div class="instruction-item slide-in-right">
                            <i class="instruction-icon fas fa-mouse-pointer"></i>
                            <strong>Navigation:</strong> Use the question palette to jump between questions. 
                            Click on any question number to navigate directly to that question.
                        </div>
                        
                        <div class="instruction-item slide-in-left">
                            <i class="instruction-icon fas fa-check-circle"></i>
                            <strong>Answer Selection:</strong> Click on any option (A, B, C, or D) to select your answer. 
                            You can change your answer anytime before submitting.
                        </div>
                        
                        <div class="instruction-item slide-in-right">
                            <i class="instruction-icon fas fa-palette"></i>
                            <strong>Question Status:</strong> Questions are color-coded in the palette:
                            <br>
                            <span class="badge bg-success me-2 mt-1">Green</span> Answered
                            <span class="badge bg-secondary me-2 mt-1">Gray</span> Unanswered
                            <span class="badge bg-primary me-2 mt-1">Blue</span> Current Question
                        </div>
                        
                        <div class="instruction-item slide-in-left">
                            <i class="instruction-icon fas fa-ban"></i>
                            <strong>No Negative Marking:</strong> There is no penalty for wrong answers, 
                            so attempt all questions even if you're unsure.
                        </div>
                        
                        <div class="instruction-item slide-in-right">
                            <i class="instruction-icon fas fa-paper-plane"></i>
                            <strong>Submission:</strong> Click "Submit Exam" on the last question or use the submit button 
                            when you're ready. You'll see a confirmation dialog before final submission.
                        </div>
                        
                        <div class="instruction-item slide-in-left">
                            <i class="instruction-icon fas fa-wifi"></i>
                            <strong>Technical Requirements:</strong> Ensure stable internet connection. 
                            The exam will auto-save your progress, but avoid refreshing the page.
                        </div>
                        
                        <div class="instruction-item slide-in-right">
                            <i class="instruction-icon fas fa-shield-alt"></i>
                            <strong>Exam Integrity:</strong> This is a secure examination. 
                            Any attempt to switch tabs or use external resources may result in automatic submission.
                        </div>
                        
                        <div class="alert alert-info mt-4" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Once you start the exam, the timer cannot be paused. 
                            Make sure you're ready before clicking "Start Exam" below.
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-secondary me-3" onclick="confirmExit()">
                                <i class="fas fa-arrow-left me-2"></i>Back to Login
                            </button>
                            <button type="button" class="btn btn-success btn-lg" onclick="startExam()">
                                <i class="fas fa-play me-2"></i>Start Examination
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function startExam() {
            if (confirm('Are you ready to start the examination? Once started, the timer cannot be paused.')) {
                window.location.href = 'exam.php';
            }
        }
        
        function confirmExit() {
            if (confirm('Are you sure you want to go back to login? You will need to enter your details again.')) {
                window.location.href = 'logout.php';
            }
        }
        
        // Prevent page refresh during instructions
        window.addEventListener('beforeunload', function (e) {
            e.preventDefault();
            e.returnValue = '';
        });
        
        // Animation delays
        document.addEventListener('DOMContentLoaded', function() {
            const slideLeftElements = document.querySelectorAll('.slide-in-left');
            const slideRightElements = document.querySelectorAll('.slide-in-right');
            
            slideLeftElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.2}s`;
            });
            
            slideRightElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.2 + 0.1}s`;
            });
        });
    </script>
</body>
</html>