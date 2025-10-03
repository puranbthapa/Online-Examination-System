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

// Get exam ID from URL parameter
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : null;

if (!$exam_id) {
    header("Location: manage_exams.php?error=Invalid exam ID");
    exit();
}

// Get exam details
$exam_stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$exam_stmt->bind_param("i", $exam_id);
$exam_stmt->execute();
$exam_result = $exam_stmt->get_result();

if ($exam_result->num_rows == 0) {
    header("Location: manage_exams.php?error=Exam not found");
    exit();
}

$exam = $exam_result->fetch_assoc();

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_question':
                $question_text = trim($_POST['question_text']);
                $option_a = trim($_POST['option_a']);
                $option_b = trim($_POST['option_b']);
                $option_c = trim($_POST['option_c']);
                $option_d = trim($_POST['option_d']);
                $correct_answer = $_POST['correct_answer'];
                $difficulty = $_POST['difficulty'];
                $marks = intval($_POST['marks']);
                
                // First, add to general questions table
                $stmt = $conn->prepare("INSERT INTO questions (subject, class, question_text, option_a, option_b, option_c, option_d, correct_answer, marks, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssssii", $exam['subject'], $exam['class'], $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks, $difficulty);
                
                if ($stmt->execute()) {
                    $question_id = $conn->insert_id;
                    
                    // Then link to specific exam
                    $link_stmt = $conn->prepare("INSERT INTO exam_questions (exam_id, question_id, question_order) VALUES (?, ?, ?)");
                    $order = 1; // You can implement ordering later
                    $link_stmt->bind_param("iii", $exam_id, $question_id, $order);
                    
                    if ($link_stmt->execute()) {
                        $success_message = "Question added successfully!";
                    } else {
                        $error_message = "Error linking question to exam: " . $conn->error;
                    }
                    $link_stmt->close();
                } else {
                    $error_message = "Error adding question: " . $conn->error;
                }
                $stmt->close();
                break;
                
            case 'delete_question':
                $question_id = intval($_POST['question_id']);
                
                // Remove from exam_questions link
                $unlink_stmt = $conn->prepare("DELETE FROM exam_questions WHERE exam_id = ? AND question_id = ?");
                $unlink_stmt->bind_param("ii", $exam_id, $question_id);
                
                if ($unlink_stmt->execute()) {
                    $success_message = "Question removed from exam successfully!";
                } else {
                    $error_message = "Error removing question: " . $conn->error;
                }
                $unlink_stmt->close();
                break;
        }
    }
}

// Get questions for this exam
$questions_query = "
    SELECT q.*, eq.question_order 
    FROM questions q 
    LEFT JOIN exam_questions eq ON q.id = eq.question_id 
    WHERE (eq.exam_id = ? OR (q.subject = ? AND q.class = ? AND q.id NOT IN (SELECT question_id FROM exam_questions WHERE exam_id = ?)))
    ORDER BY eq.exam_id DESC, q.created_at DESC
";
$questions_stmt = $conn->prepare($questions_query);
$questions_stmt->bind_param("issi", $exam_id, $exam['subject'], $exam['class'], $exam_id);
$questions_stmt->execute();
$questions_result = $questions_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - <?php echo htmlspecialchars($exam['title']); ?></title>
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

        .question-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        .question-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .question-card.in-exam {
            border-left: 4px solid #28a745;
            background: rgba(40, 167, 69, 0.1);
        }

        .question-card.available {
            border-left: 4px solid #ffc107;
            background: rgba(255, 193, 7, 0.1);
        }

        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            transform: translateY(-2px);
            color: white;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #667eea;
            color: #333;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .option-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        .correct-option {
            background: rgba(40, 167, 69, 0.3);
            border: 2px solid #28a745;
        }

        .difficulty-easy { color: #28a745; }
        .difficulty-medium { color: #ffc107; }
        .difficulty-hard { color: #dc3545; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-question-circle me-2"></i>
                Question Management
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="manage_exams.php">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Exams
                </a>
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-home me-1"></i>
                    Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Success/Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="glass-container">
            <!-- Exam Info Header -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1 class="header-title">
                        <i class="fas fa-clipboard-question me-3"></i>
                        Questions for: <?php echo htmlspecialchars($exam['title']); ?>
                    </h1>
                    <div class="text-light">
                        <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                        <p class="mb-1"><i class="fas fa-school me-2"></i><strong>Class:</strong> <?php echo htmlspecialchars($exam['class']); ?></p>
                        <p class="mb-0"><i class="fas fa-question-circle me-2"></i><strong>Required Questions:</strong> <?php echo $exam['total_questions']; ?></p>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="btn-group" role="group">
                        <a href="bulk_questions.php<?php echo $exam_id ? '?exam_id=' . $exam_id : ''; ?>" class="btn btn-warning btn-lg me-2">
                            <i class="fas fa-file-excel me-2"></i>
                            Bulk Import/Export
                        </a>
                        <button class="btn btn-custom btn-lg" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                            <i class="fas fa-plus me-2"></i>
                            Add New Question
                        </button>
                    </div>
                </div>
            </div>

            <!-- Questions List -->
            <div class="row">
                <?php if ($questions_result && $questions_result->num_rows > 0): ?>
                    <?php while($question = $questions_result->fetch_assoc()): 
                        $is_in_exam = !is_null($question['question_order']);
                    ?>
                        <div class="col-12">
                            <div class="question-card <?php echo $is_in_exam ? 'in-exam' : 'available'; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <?php if ($is_in_exam): ?>
                                                <span class="badge bg-success me-2">
                                                    <i class="fas fa-check me-1"></i>In Exam
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark me-2">
                                                    <i class="fas fa-clock me-1"></i>Available
                                                </span>
                                            <?php endif; ?>
                                            <span class="badge difficulty-<?php echo $question['difficulty']; ?>">
                                                <i class="fas fa-signal me-1"></i><?php echo ucfirst($question['difficulty']); ?>
                                            </span>
                                            <span class="badge bg-info ms-2">
                                                <i class="fas fa-star me-1"></i><?php echo $question['marks']; ?> marks
                                            </span>
                                        </div>
                                        <h5><?php echo htmlspecialchars($question['question_text']); ?></h5>
                                    </div>
                                    <div class="text-end">
                                        <?php if ($is_in_exam): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_question">
                                                <input type="hidden" name="question_id" value="<?php echo $question['id']; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this question from the exam?')">
                                                    <i class="fas fa-times me-1"></i>Remove
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="options-grid">
                                    <div class="option-badge <?php echo $question['correct_answer'] == 'A' ? 'correct-option' : ''; ?>">
                                        <strong>A)</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                                    </div>
                                    <div class="option-badge <?php echo $question['correct_answer'] == 'B' ? 'correct-option' : ''; ?>">
                                        <strong>B)</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                                    </div>
                                    <div class="option-badge <?php echo $question['correct_answer'] == 'C' ? 'correct-option' : ''; ?>">
                                        <strong>C)</strong> <?php echo htmlspecialchars($question['option_c']); ?>
                                    </div>
                                    <div class="option-badge <?php echo $question['correct_answer'] == 'D' ? 'correct-option' : ''; ?>">
                                        <strong>D)</strong> <?php echo htmlspecialchars($question['option_d']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="question-card text-center">
                            <i class="fas fa-clipboard-question" style="font-size: 4rem; color: #ffd700; margin-bottom: 1rem;"></i>
                            <h4>No Questions Available</h4>
                            <p class="mb-3">Start by adding questions for this exam.</p>
                            <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                                <i class="fas fa-plus me-2"></i>
                                Add First Question
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Question Modal -->
    <div class="modal fade" id="addQuestionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: rgba(255, 255, 255, 0.95);">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Add New Question
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_question">
                        
                        <div class="mb-3">
                            <label for="question_text" class="form-label">Question Text</label>
                            <textarea class="form-control" id="question_text" name="question_text" rows="3" required placeholder="Enter your question here..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="option_a" class="form-label">Option A</label>
                                <input type="text" class="form-control" id="option_a" name="option_a" required placeholder="First option">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_b" class="form-label">Option B</label>
                                <input type="text" class="form-control" id="option_b" name="option_b" required placeholder="Second option">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="option_c" class="form-label">Option C</label>
                                <input type="text" class="form-control" id="option_c" name="option_c" required placeholder="Third option">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_d" class="form-label">Option D</label>
                                <input type="text" class="form-control" id="option_d" name="option_d" required placeholder="Fourth option">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="correct_answer" class="form-label">Correct Answer</label>
                                <select class="form-select" id="correct_answer" name="correct_answer" required>
                                    <option value="">Choose correct option</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="difficulty" class="form-label">Difficulty</label>
                                <select class="form-select" id="difficulty" name="difficulty" required>
                                    <option value="easy">Easy</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="hard">Hard</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="marks" class="form-label">Marks</label>
                                <input type="number" class="form-control" id="marks" name="marks" min="1" max="10" value="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-custom">
                            <i class="fas fa-save me-2"></i>Add Question
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>