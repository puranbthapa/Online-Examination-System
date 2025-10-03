<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['student_name']) || !isset($_SESSION['roll_number'])) {
    header("Location: index.php?error=Please login first");
    exit();
}

// Check if exam is completed
if (!isset($_SESSION['exam_completed']) || !$_SESSION['exam_completed']) {
    header("Location: exam.php");
    exit();
}

// Get exam data
$questions = $_SESSION['questions'];
$student_answers = isset($_SESSION['answers']) ? $_SESSION['answers'] : array();

// Calculate results
$total_questions = 10;
$correct_answers = 0;
$results = array();

foreach ($questions as $qNum => $question) {
    $student_answer = isset($student_answers[$qNum]) ? $student_answers[$qNum] : null;
    $correct_answer = $question['correct'];
    $is_correct = ($student_answer === $correct_answer);
    
    if ($is_correct) {
        $correct_answers++;
    }
    
    $results[$qNum] = array(
        'question' => $question['question'],
        'options' => $question['options'],
        'student_answer' => $student_answer,
        'correct_answer' => $correct_answer,
        'is_correct' => $is_correct
    );
}

$total_marks = $correct_answers;
$percentage = ($correct_answers / $total_questions) * 100;

// Calculate exam duration
$exam_duration = 0;
if (isset($_SESSION['exam_start_time']) && isset($_SESSION['exam_end_time'])) {
    $exam_duration = $_SESSION['exam_end_time'] - $_SESSION['exam_start_time'];
}

// Determine performance grade
$grade = '';
$grade_class = '';
if ($percentage >= 90) {
    $grade = 'Excellent';
    $grade_class = 'text-success';
} elseif ($percentage >= 75) {
    $grade = 'Very Good';
    $grade_class = 'text-info';
} elseif ($percentage >= 60) {
    $grade = 'Good';
    $grade_class = 'text-primary';
} elseif ($percentage >= 40) {
    $grade = 'Fair';
    $grade_class = 'text-warning';
} else {
    $grade = 'Needs Improvement';
    $grade_class = 'text-danger';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="result-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Result Card -->
                    <div class="result-card fade-in">
                        <div class="trophy-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        
                        <h2 class="text-gradient mb-3">Examination Results</h2>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Student Information</h5>
                                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['student_name']); ?></p>
                                <p class="mb-1"><strong>Roll Number:</strong> <?php echo htmlspecialchars($_SESSION['roll_number']); ?></p>
                                <p class="mb-1"><strong>Subject:</strong> Computer Science</p>
                                <p class="mb-0"><strong>Class:</strong> 8th Grade</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Exam Details</h5>
                                <p class="mb-1"><strong>Date:</strong> <?php echo date('F j, Y'); ?></p>
                                <p class="mb-1"><strong>Duration:</strong> <?php echo sprintf('%02d:%02d', floor($exam_duration/60), $exam_duration%60); ?></p>
                                <p class="mb-1"><strong>Total Questions:</strong> <?php echo $total_questions; ?></p>
                                <p class="mb-0"><strong>Questions Attempted:</strong> <?php echo count($student_answers); ?></p>
                            </div>
                        </div>
                        
                        <div class="score-display">
                            <?php echo $total_marks; ?>/<?php echo $total_questions; ?>
                        </div>
                        
                        <div class="percentage-display">
                            <?php echo number_format($percentage, 2); ?>%
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="<?php echo $grade_class; ?>"><?php echo $grade; ?></h4>
                        </div>
                        
                        <div class="row text-center mb-4">
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2 text-success">Correct</h5>
                                    <p class="mb-0 fw-bold"><?php echo $correct_answers; ?></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-times-circle text-danger" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2 text-danger">Incorrect</h5>
                                    <p class="mb-0 fw-bold"><?php echo count($student_answers) - $correct_answers; ?></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-question-circle text-warning" style="font-size: 2rem;"></i>
                                    <h5 class="mt-2 text-warning">Unanswered</h5>
                                    <p class="mb-0 fw-bold"><?php echo $total_questions - count($student_answers); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button class="btn btn-primary me-2" onclick="showDetailedReview()">
                                <i class="fas fa-eye me-2"></i>View Detailed Review
                            </button>
                            <a href="view_results.php" class="btn btn-info me-2">
                                <i class="fas fa-history me-2"></i>All Results
                            </a>
                            <button class="btn btn-success me-2" onclick="printResults()">
                                <i class="fas fa-print me-2"></i>Print Results
                            </button>
                            <button class="btn btn-secondary" onclick="exitExam()">
                                <i class="fas fa-home me-2"></i>Exit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="reviewModalLabel">
                        <i class="fas fa-clipboard-list me-2"></i>Detailed Answer Review
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="review-container">
                        <?php foreach ($results as $qNum => $result): ?>
                            <div class="review-card">
                                <div class="review-question">
                                    <strong>Question <?php echo $qNum; ?>:</strong> <?php echo htmlspecialchars($result['question']); ?>
                                </div>
                                
                                <?php foreach ($result['options'] as $key => $option): ?>
                                    <div class="review-answer <?php 
                                        if ($key === $result['correct_answer']) {
                                            echo 'correct';
                                        } elseif ($key === $result['student_answer'] && $key !== $result['correct_answer']) {
                                            echo 'incorrect';
                                        } else {
                                            echo 'not-selected';
                                        }
                                    ?>">
                                        <?php if ($key === $result['correct_answer']): ?>
                                            <i class="fas fa-check-circle answer-icon text-success"></i>
                                        <?php elseif ($key === $result['student_answer'] && $key !== $result['correct_answer']): ?>
                                            <i class="fas fa-times-circle answer-icon text-danger"></i>
                                        <?php else: ?>
                                            <i class="fas fa-circle answer-icon"></i>
                                        <?php endif; ?>
                                        
                                        <strong><?php echo $key; ?>.</strong> <?php echo htmlspecialchars($option); ?>
                                        
                                        <?php if ($key === $result['student_answer']): ?>
                                            <span class="badge bg-info ms-2">Your Answer</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($key === $result['correct_answer']): ?>
                                            <span class="badge bg-success ms-2">Correct Answer</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php if (!$result['student_answer']): ?>
                                    <div class="alert alert-warning mt-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>Not Answered:</strong> You did not select any option for this question.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close Review
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showDetailedReview() {
            const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
            reviewModal.show();
        }
        
        function printResults() {
            window.print();
        }
        
        function exitExam() {
            if (confirm('Are you sure you want to exit? You can view your results again by logging in.')) {
                window.location.href = 'logout.php';
            }
        }
        
        // Prevent going back to exam
        window.addEventListener('beforeunload', function (e) {
            // Allow normal navigation for result page
        });
        
        // Animation for result display
        document.addEventListener('DOMContentLoaded', function() {
            // Animate score counting
            const scoreElement = document.querySelector('.score-display');
            const targetScore = <?php echo $total_marks; ?>;
            let currentScore = 0;
            
            const scoreInterval = setInterval(() => {
                if (currentScore <= targetScore) {
                    scoreElement.textContent = currentScore + '/<?php echo $total_questions; ?>';
                    currentScore++;
                } else {
                    clearInterval(scoreInterval);
                }
            }, 200);
            
            // Animate percentage
            setTimeout(() => {
                const percentageElement = document.querySelector('.percentage-display');
                const targetPercentage = <?php echo number_format($percentage, 2); ?>;
                let currentPercentage = 0;
                
                const percentageInterval = setInterval(() => {
                    if (currentPercentage <= targetPercentage) {
                        percentageElement.textContent = currentPercentage.toFixed(2) + '%';
                        currentPercentage += targetPercentage / 20;
                    } else {
                        percentageElement.textContent = targetPercentage + '%';
                        clearInterval(percentageInterval);
                    }
                }, 50);
            }, 2000);
            
            // Trophy bounce animation
            setTimeout(() => {
                const trophy = document.querySelector('.trophy-icon');
                trophy.style.animation = 'bounce 2s infinite';
            }, 3000);
        });
        
        // Print styles
        const style = document.createElement('style');
        style.textContent = `
            @media print {
                .btn, .modal { display: none !important; }
                .result-card { box-shadow: none !important; margin: 0 !important; }
                body { background: white !important; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>