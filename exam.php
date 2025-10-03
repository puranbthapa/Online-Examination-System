<?php
/*
 * ========================================================================
 * ONLINE EXAMINATION SYSTEM - EXAMINATION INTERFACE
 * ========================================================================
 * 
 * VENDOR: Eastlink Cloud Pvt. Ltd.
 * AUTHOR: Developer Team
 * CREATED: October 2025
 * CONTACT: puran@eastlink.net.np
 * WEBSITE: eastlink.com.np
 * PHONE: +977-01-4101181
 * ADDRESS: Tripureshwor, Kathmandu, Nepal
 * 
 * ========================================================================
 */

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

// Check if user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php?error=Please login first");
    exit();
}

// Get student details
$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Get exam subject from session (set in instructions.php)
$exam_subject = isset($_SESSION['exam_subject']) ? $_SESSION['exam_subject'] : 'Computer Science';

// Check if exam is already completed
if (isset($_SESSION['exam_completed']) && $_SESSION['exam_completed']) {
    header("Location: results.php");
    exit();
}

// Start exam timer if not already started
if (!isset($_SESSION['exam_started']) || !$_SESSION['exam_started']) {
    $_SESSION['exam_started'] = true;
    $_SESSION['exam_start_time'] = time();
    // Use exam duration from session if available, otherwise default to 20 minutes
    if (!isset($_SESSION['exam_duration'])) {
        $_SESSION['exam_duration'] = 20 * 60; // 20 minutes in seconds
    }
}

// Initialize answers array if not exists
if (!isset($_SESSION['answers'])) {
    $_SESSION['answers'] = array();
}

// Get total questions from session or default to 10
$total_questions = isset($_SESSION['exam_total_questions']) ? $_SESSION['exam_total_questions'] : 10;

// Fetch questions from database based on subject and class
// Check if questions are already set in session to maintain consistency
if (!isset($_SESSION['questions']) || empty($_SESSION['questions'])) {
    $stmt = $conn->prepare("SELECT * FROM questions WHERE subject = ? AND class = ? ORDER BY RAND() LIMIT ?");
    $stmt->bind_param("ssi", $exam_subject, $student['class'], $total_questions);
    $stmt->execute();
    $result = $stmt->get_result();

    $questions = array();
    $question_number = 1;

    while ($row = $result->fetch_assoc()) {
        $questions[$question_number] = array(
            'id' => $row['id'],
            'question' => $row['question_text'],
            'options' => array(
                'A' => $row['option_a'],
                'B' => $row['option_b'],
                'C' => $row['option_c'],
                'D' => $row['option_d']
            ),
            'correct' => $row['correct_answer']
        );
        $question_number++;
    }
    
    // Store questions in session for consistency
    $_SESSION['questions'] = $questions;
} else {
    // Use existing questions from session
    $questions = $_SESSION['questions'];
}

// If no questions found for this subject/class, show error
if (empty($questions)) {
    echo "<div class='alert alert-danger text-center'>";
    echo "<h4><i class='fas fa-exclamation-triangle'></i> No Questions Available</h4>";
    echo "<p>No questions are available for " . htmlspecialchars($exam_subject) . " - Class " . htmlspecialchars($student['class']) . "</p>";
    echo "<a href='select_subject.php' class='btn btn-primary'>Select Another Subject</a>";
    echo "</div>";
    exit();
}

// Store questions in session for result calculation
$_SESSION['questions'] = $questions;

// Get current question number
$current_question = isset($_GET['q']) ? (int)$_GET['q'] : 1;
if ($current_question < 1) $current_question = 1;
if ($current_question > 10) $current_question = 10;

// Process answer submission via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'save_answer') {
        $question_num = (int)$_POST['question'];
        $answer = $_POST['answer'];
        $_SESSION['answers'][$question_num] = $answer;
        echo json_encode(['status' => 'success']);
        exit();
    }
    
    if ($_POST['action'] == 'submit_exam') {
        try {
            $_SESSION['exam_completed'] = true;
            $_SESSION['exam_end_time'] = time();
            
            // Calculate results
            $correct_answers = 0;
            foreach ($questions as $qNum => $question) {
                if (isset($_SESSION['answers'][$qNum]) && $_SESSION['answers'][$qNum] === $question['correct']) {
                    $correct_answers++;
                }
            }
            
            $percentage = ($correct_answers / 10) * 100;
            $duration = $_SESSION['exam_end_time'] - $_SESSION['exam_start_time'];
            
            // Store results in results table
            $exam_id = isset($_SESSION['exam_id']) ? $_SESSION['exam_id'] : 1; // Default to 1 if not set
            
            // Check if result already exists
            $check_result = $conn->prepare("SELECT id FROM results WHERE student_id = ? AND exam_id = ?");
            $check_result->bind_param("ii", $student_id, $exam_id);
            $check_result->execute();
            $existing_result = $check_result->get_result()->num_rows > 0;
            $check_result->close();
            
            if (!$existing_result) {
                // Insert new result
                $insert_result = $conn->prepare("INSERT INTO results (student_id, exam_id, total_questions, correct_answers, total_marks, percentage, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?, FROM_UNIXTIME(?), FROM_UNIXTIME(?), 'completed')");
                $insert_result->bind_param("iiiiddii", 
                    $student_id, 
                    $exam_id, 
                    $total_questions,
                    $correct_answers, 
                    $correct_answers, 
                    $percentage,
                    $_SESSION['exam_start_time'],
                    $_SESSION['exam_end_time']
                );
                
                if (!$insert_result->execute()) {
                    throw new Exception("Results insert failed: " . $insert_result->error);
                }
                $insert_result->close();
            }
            
            // Update exam session in database if exists
            if (isset($_SESSION['session_id'])) {
                $stmt = $conn->prepare("UPDATE exam_sessions SET 
                    end_time = NOW(), 
                    duration = ?, 
                    answered_questions = ?, 
                    correct_answers = ?, 
                    total_marks = ?, 
                    percentage = ?, 
                    status = 'completed',
                    answers = ?
                    WHERE id = ?");
                
                if ($stmt) {
                    $answers_json = json_encode($_SESSION['answers']);
                    $answered_count = count($_SESSION['answers']);
                    $stmt->bind_param("iiidisi", 
                        $duration, 
                        $answered_count, 
                        $correct_answers, 
                        $percentage, 
                        $correct_answers, 
                        $answers_json,
                        $_SESSION['session_id']
                    );
                    
                    if (!$stmt->execute()) {
                        throw new Exception("Database update failed: " . $stmt->error);
                    }
                    $stmt->close();
                } else {
                    throw new Exception("Database prepare failed: " . $conn->error);
                }
            }
            
            echo json_encode(['status' => 'success', 'redirect' => 'results.php']);
            exit();
            
        } catch (Exception $e) {
            error_log("Exam submission error: " . $e->getMessage());
            echo json_encode([
                'status' => 'error', 
                'message' => 'Failed to submit exam. Please try again.'
            ]);
            exit();
        }
    }
}

// Calculate remaining time
$elapsed_time = time() - $_SESSION['exam_start_time'];
$remaining_time = $_SESSION['exam_duration'] - $elapsed_time;

// Auto-submit if time is up
if ($remaining_time <= 0) {
    $_SESSION['exam_completed'] = true;
    $_SESSION['exam_end_time'] = $_SESSION['exam_start_time'] + $_SESSION['exam_duration'];
    header("Location: results.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Examination - Computer Science Class 8</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="exam-container">
    <!-- Navigation Bar -->
    <nav class="exam-navbar">
        <div class="container-fluid">
            <div class="row align-items-center w-100">
                <div class="col-md-4">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2 text-primary"></i>
                        <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                        <small class="text-muted">(<?php echo htmlspecialchars($_SESSION['roll_number']); ?>)</small>
                    </h5>
                </div>
                <div class="col-md-4 text-center">
                    <h4 class="mb-0 text-primary">
                        <i class="fas fa-laptop-code me-2"></i>Computer Science Exam
                    </h4>
                </div>
                <div class="col-md-4 text-end">
                    <div class="timer-display" id="timer">
                        <i class="fas fa-clock me-2"></i>
                        <span id="time-remaining"><?php echo sprintf('%02d:%02d', floor($remaining_time/60), $remaining_time%60); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Question Palette Sidebar -->
            <div class="col-lg-3">
                <div class="question-palette">
                    <h5 class="text-center mb-3">
                        <i class="fas fa-th me-2"></i>Question Palette
                    </h5>
                    <div class="text-center mb-3">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <div class="question-badge <?php 
                                if ($i == $current_question) echo 'current';
                                elseif (isset($_SESSION['answers'][$i])) echo 'answered';
                                else echo 'unanswered';
                            ?>" onclick="navigateToQuestion(<?php echo $i; ?>)">
                                <?php echo $i; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    
                    <!-- Legend -->
                    <div class="mt-3">
                        <small class="text-muted d-block mb-1">
                            <span class="badge bg-success me-2"></span>Answered
                        </small>
                        <small class="text-muted d-block mb-1">
                            <span class="badge bg-secondary me-2"></span>Unanswered
                        </small>
                        <small class="text-muted d-block">
                            <span class="badge bg-primary me-2"></span>Current
                        </small>
                    </div>
                </div>
                
                <!-- Progress Card -->
                <div class="progress-container">
                    <h6 class="mb-3">
                        <i class="fas fa-chart-line me-2"></i>Progress
                    </h6>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar" id="progress-bar" style="width: <?php echo (count($_SESSION['answers'])/10)*100; ?>%"></div>
                    </div>
                    <small class="text-muted">
                        <span id="answered-count"><?php echo count($_SESSION['answers']); ?></span>/10 Questions Answered
                    </small>
                </div>
            </div>
            
            <!-- Main Question Area -->
            <div class="col-lg-9">
                <div class="question-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="question-title">
                            <i class="fas fa-question-circle me-2"></i>
                            Question <?php echo $current_question; ?> of 10
                        </div>
                        <div class="text-muted">
                            <i class="fas fa-star me-1"></i>1 Mark
                        </div>
                    </div>
                    
                    <div class="question-text mb-4">
                        <h5><?php echo $questions[$current_question]['question']; ?></h5>
                    </div>
                    
                    <div class="options-container">
                        <?php foreach ($questions[$current_question]['options'] as $key => $option): ?>
                            <div class="option-card <?php echo (isset($_SESSION['answers'][$current_question]) && $_SESSION['answers'][$current_question] == $key) ? 'selected' : ''; ?>" 
                                 onclick="selectOption('<?php echo $key; ?>', <?php echo $current_question; ?>)">
                                <span class="option-label"><?php echo $key; ?></span>
                                <?php echo $option; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <div class="navigation-buttons">
                        <div>
                            <?php if ($current_question > 1): ?>
                                <button class="nav-btn btn-prev" onclick="navigateToQuestion(<?php echo $current_question - 1; ?>)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <?php if ($current_question < 10): ?>
                                <button class="nav-btn btn-next" onclick="navigateToQuestion(<?php echo $current_question + 1; ?>)">
                                    Next<i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            <?php else: ?>
                                <button class="nav-btn btn-submit" onclick="submitExam()">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Exam
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Confirmation Modal -->
    <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="submitModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Submission
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-question-circle text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <p class="text-center">Are you sure you want to submit your exam?</p>
                    <div class="text-center">
                        <span class="badge bg-success me-2" id="answered-summary"><?php echo count($_SESSION['answers']); ?> Answered</span>
                        <span class="badge bg-secondary" id="unanswered-summary"><?php echo 10 - count($_SESSION['answers']); ?> Unanswered</span>
                    </div>
                    <div class="alert alert-warning mt-3">
                        <small><strong>Warning:</strong> Once submitted, you cannot change your answers.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmSubmitBtn" onclick="confirmSubmit()">
                        <i class="fas fa-paper-plane me-2"></i>Submit Exam
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let remainingTime = <?php echo $remaining_time; ?>;
        let currentQuestion = <?php echo $current_question; ?>;
        let answers = <?php echo json_encode($_SESSION['answers']); ?>;
        
        // Timer functionality
        function updateTimer() {
            if (remainingTime <= 0) {
                autoSubmitExam();
                return;
            }
            
            const minutes = Math.floor(remainingTime / 60);
            const seconds = remainingTime % 60;
            document.getElementById('time-remaining').textContent = 
                String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            
            // Change timer color when less than 5 minutes
            const timerElement = document.getElementById('timer');
            if (remainingTime <= 300 && remainingTime > 60) {
                timerElement.style.background = 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)';
            } else if (remainingTime <= 60) {
                timerElement.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%)';
                timerElement.style.animation = 'pulse 1s infinite';
            }
            
            remainingTime--;
        }
        
        // Start timer
        setInterval(updateTimer, 1000);
        
        // Navigate to question
        function navigateToQuestion(questionNum) {
            // Enable safe navigation to prevent beforeunload warning
            enableSafeNavigation();
            window.location.href = `exam.php?q=${questionNum}`;
        }
        
        // Select option
        function selectOption(option, questionNum) {
            // Visual feedback
            document.querySelectorAll('.option-card').forEach(card => {
                card.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            
            // Save answer
            answers[questionNum] = option;
            
            // Send AJAX request to save answer
            fetch('exam.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=save_answer&question=${questionNum}&answer=${option}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    updateProgress();
                    updateQuestionPalette(questionNum);
                }
            });
        }
        
        // Update progress
        function updateProgress() {
            const answeredCount = Object.keys(answers).length;
            const progressPercentage = (answeredCount / 10) * 100;
            
            document.getElementById('progress-bar').style.width = progressPercentage + '%';
            document.getElementById('answered-count').textContent = answeredCount;
        }
        
        // Update question palette
        function updateQuestionPalette(questionNum) {
            const badges = document.querySelectorAll('.question-badge');
            badges.forEach((badge, index) => {
                const qNum = index + 1;
                badge.classList.remove('answered', 'unanswered', 'current');
                
                if (qNum === currentQuestion) {
                    badge.classList.add('current');
                } else if (answers[qNum]) {
                    badge.classList.add('answered');
                } else {
                    badge.classList.add('unanswered');
                }
            });
        }
        
        // Submit exam
        function submitExam() {
            console.log('submitExam function called');
            const answeredCount = Object.keys(answers).length;
            const unansweredCount = 10 - answeredCount;
            
            document.getElementById('answered-summary').textContent = answeredCount + ' Answered';
            document.getElementById('unanswered-summary').textContent = unansweredCount + ' Unanswered';
            
            const submitModal = new bootstrap.Modal(document.getElementById('submitModal'));
            submitModal.show();
            console.log('Submit modal should be visible now');
        }
        
        // Confirm submit
        function confirmSubmit() {
            console.log('confirmSubmit function called');
            
            // Show loading state
            const submitBtn = document.getElementById('confirmSubmitBtn');
            if (!submitBtn) {
                console.error('Submit button not found');
                return;
            }
            
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            submitBtn.disabled = true;
            
            fetch('exam.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=submit_exam'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Enable safe navigation to prevent beforeunload warning
                    enableSafeNavigation();
                    window.location.href = data.redirect;
                } else {
                    throw new Error(data.message || 'Submission failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting exam: ' + error.message + '. Please try again.');
                
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }
        
        // Auto submit when time expires
        function autoSubmitExam() {
            fetch('exam.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=submit_exam'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    alert('Time\'s up! Your exam has been automatically submitted.');
                    // Enable safe navigation to prevent beforeunload warning
                    enableSafeNavigation();
                    window.location.href = data.redirect;
                } else {
                    throw new Error(data.message || 'Auto-submission failed');
                }
            })
            .catch(error => {
                console.error('Auto-submit error:', error);
                alert('Error auto-submitting exam. Please submit manually.');
                // Don't redirect on error, let user try manual submit
            });
        }
        
        // Beforeunload handler function
        function handleBeforeUnload(e) {
            // Show warning for accidental page leaving
            const confirmationMessage = 'Are you sure you want to leave? Your exam progress will be lost.';
            e.preventDefault();
            e.returnValue = confirmationMessage;
            return confirmationMessage;
        }
        
        // Function to enable safe navigation (temporarily remove beforeunload warning)
        function enableSafeNavigation() {
            window.removeEventListener('beforeunload', handleBeforeUnload);
        }
        
        // Add the beforeunload protection initially
        window.addEventListener('beforeunload', handleBeforeUnload);
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateProgress();
            
            // Add smooth transitions
            document.querySelectorAll('.option-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('selected')) {
                        this.style.transform = 'translateX(0)';
                    }
                });
            });
        });
    </script>
    
    <!-- Vendor Footer -->
    <div class="vendor-footer text-center" style="position: fixed; bottom: 0; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 5px 10px; border-radius: 5px 5px 0 0; font-size: 11px; z-index: 1000;">
        <small>Powered by <strong>Eastlink Cloud</strong></small>
    </div>
</body>
</html>