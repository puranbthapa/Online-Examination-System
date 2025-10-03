<?php
session_start();

// Check admin authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX requests for question management
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_question') {
        $question_text = $_POST['question_text'] ?? '';
        $option_a = $_POST['option_a'] ?? '';
        $option_b = $_POST['option_b'] ?? '';
        $option_c = $_POST['option_c'] ?? '';
        $option_d = $_POST['option_d'] ?? '';
        $correct_answer = $_POST['correct_answer'] ?? '';
        $marks = $_POST['marks'] ?? 1;
        $subject = $_POST['subject'] ?? 'Computer Science';
        
        $stmt = $conn->prepare("INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_answer, marks, subject) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssds", $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks, $subject);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Question added successfully', 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add question: ' . $conn->error]);
        }
        exit();
    }
    
    if ($action === 'edit_question') {
        $question_id = $_POST['question_id'] ?? '';
        $question_text = $_POST['question_text'] ?? '';
        $option_a = $_POST['option_a'] ?? '';
        $option_b = $_POST['option_b'] ?? '';
        $option_c = $_POST['option_c'] ?? '';
        $option_d = $_POST['option_d'] ?? '';
        $correct_answer = $_POST['correct_answer'] ?? '';
        $marks = $_POST['marks'] ?? 1;
        $subject = $_POST['subject'] ?? 'Computer Science';
        
        $stmt = $conn->prepare("UPDATE questions SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_answer=?, marks=?, subject=? WHERE id=?");
        $stmt->bind_param("ssssssdsi", $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks, $subject, $question_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Question updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update question: ' . $conn->error]);
        }
        exit();
    }
    
    if ($action === 'delete_question') {
        $question_id = $_POST['question_id'] ?? '';
        
        $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
        $stmt->bind_param("i", $question_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Question deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete question: ' . $conn->error]);
        }
        exit();
    }
    
    if ($action === 'get_question') {
        $question_id = $_POST['question_id'] ?? '';
        
        $stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
        $stmt->bind_param("i", $question_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode(['status' => 'success', 'question' => $row]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Question not found']);
        }
        exit();
    }
    
    if ($action === 'search_questions') {
        $search_term = $_POST['search_term'] ?? '';
        $subject_filter = $_POST['subject_filter'] ?? '';
        
        $where_conditions = [];
        $params = [];
        $types = '';
        
        if (!empty($search_term)) {
            $where_conditions[] = "question_text LIKE ?";
            $params[] = "%$search_term%";
            $types .= 's';
        }
        
        if (!empty($subject_filter)) {
            $where_conditions[] = "subject = ?";
            $params[] = $subject_filter;
            $types .= 's';
        }
        
        $where_clause = empty($where_conditions) ? '' : 'WHERE ' . implode(' AND ', $where_conditions);
        
        $query = "SELECT * FROM questions $where_clause ORDER BY id DESC";
        
        if (!empty($params)) {
            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query($query);
        }
        
        $questions = [];
        while ($row = $result->fetch_assoc()) {
            $questions[] = $row;
        }
        
        echo json_encode(['status' => 'success', 'questions' => $questions]);
        exit();
    }
}

// Get question statistics
$stats_query = "SELECT 
    COUNT(*) as total_questions,
    COUNT(DISTINCT subject) as total_subjects,
    AVG(marks) as avg_marks,
    MAX(marks) as max_marks
    FROM questions";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get questions by subject
$subject_stats_query = "SELECT subject, COUNT(*) as count FROM questions GROUP BY subject ORDER BY count DESC";
$subject_stats_result = $conn->query($subject_stats_query);

// Get all questions (default view)
$questions_query = "SELECT * FROM questions ORDER BY id DESC";
$questions_result = $conn->query($questions_query);

// Get unique subjects for filter
$subjects_query = "SELECT DISTINCT subject FROM questions ORDER BY subject";
$subjects_result = $conn->query($subjects_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Bank Management - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .questions-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .questions-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .questions-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
        }
        
        .header-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border: 2px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 30px;
        }
        
        .stat-mini-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-mini-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
        }
        
        .stat-mini-card.stat-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .stat-mini-card.stat-warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .stat-mini-card.stat-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 20px;
        }
        
        .table tbody tr {
            transition: background-color 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        
        .table td {
            padding: 15px 20px;
            vertical-align: middle;
            border-color: rgba(0,0,0,0.05);
        }
        
        .section-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-left: 20px;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            border-radius: 25px 25px 0 0;
            margin: -40px -40px 30px -40px;
        }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin: 0 2px;
        }
        
        .question-preview {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .option-preview {
            font-size: 0.875rem;
            line-height: 1.4;
        }
        
        .subject-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: none;
        }
        
        .modal-header .btn-close {
            filter: invert(1);
        }
    </style>
</head>
<body class="questions-container">
    <div class="container">
        <!-- Header -->
        <div class="header-card">
            <div class="admin-header">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">
                                <i class="fas fa-question-circle me-3"></i>Question Bank Management
                            </h2>
                            <p class="mb-0 opacity-90">Create, edit, and organize examination questions</p>
                        </div>
                        <div>
                            <a href="admin.php" class="btn btn-light me-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                            <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                                <i class="fas fa-plus me-2"></i>Add Question
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-mini-card">
                        <h4><?php echo $stats['total_questions'] ?: 0; ?></h4>
                        <small>Total Questions</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-success">
                        <h4><?php echo $stats['total_subjects'] ?: 0; ?></h4>
                        <small>Subjects</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-warning">
                        <h4><?php echo number_format($stats['avg_marks'] ?: 0, 1); ?></h4>
                        <small>Avg. Points</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini-card stat-info">
                        <h4><?php echo $stats['max_marks'] ?: 0; ?></h4>
                        <small>Max Points</small>
                    </div>
                </div>
            </div>
            
            <!-- Subject Distribution -->
            <div class="row mt-3">
                <div class="col-12">
                    <h6 class="text-muted mb-3">Subject Distribution:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php while ($subject_row = $subject_stats_result->fetch_assoc()): ?>
                            <span class="subject-badge">
                                <?php echo htmlspecialchars($subject_row['subject']); ?>
                                <span class="badge bg-light text-dark ms-2"><?php echo $subject_row['count']; ?></span>
                            </span>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="questions-card">
            <h5 class="section-title"><i class="fas fa-search me-2"></i>Search & Filter</h5>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Search Questions</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by question text...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Subject</label>
                    <select class="form-select" id="subjectFilter">
                        <option value="">All Subjects</option>
                        <?php 
                        // Reset result pointer
                        $subjects_result = $conn->query("SELECT DISTINCT subject FROM questions ORDER BY subject");
                        while ($subject_row = $subjects_result->fetch_assoc()): 
                        ?>
                            <option value="<?php echo htmlspecialchars($subject_row['subject']); ?>">
                                <?php echo htmlspecialchars($subject_row['subject']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button class="btn btn-primary" onclick="searchQuestions()">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <button class="btn btn-outline-secondary btn-sm me-2" onclick="clearSearch()">
                        <i class="fas fa-times me-2"></i>Clear
                    </button>
                    <button class="btn btn-outline-info btn-sm me-2" onclick="exportQuestions()">
                        <i class="fas fa-download me-2"></i>Export Questions
                    </button>
                    <button class="btn btn-outline-success btn-sm" onclick="importQuestions()">
                        <i class="fas fa-upload me-2"></i>Import Questions
                    </button>
                </div>
            </div>
        </div>

        <!-- Questions Table -->
        <div class="questions-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="section-title mb-0"><i class="fas fa-list me-2"></i>All Questions</h5>
                <button class="btn btn-outline-primary btn-sm" onclick="refreshQuestions()">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
            </div>
            
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table mb-0" id="questionsTable">
                        <thead>
                            <tr>
                                <th width="5%"><i class="fas fa-hashtag me-2"></i>ID</th>
                                <th width="30%"><i class="fas fa-question me-2"></i>Question</th>
                                <th width="25%"><i class="fas fa-list me-2"></i>Options</th>
                                <th width="8%"><i class="fas fa-check me-2"></i>Answer</th>
                                <th width="8%"><i class="fas fa-star me-2"></i>Points</th>
                                <th width="12%"><i class="fas fa-book me-2"></i>Subject</th>
                                <th width="12%"><i class="fas fa-cogs me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="questionsTableBody">
                            <?php if ($questions_result->num_rows > 0): ?>
                                <?php while ($question = $questions_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark fw-bold"><?php echo $question['id']; ?></span>
                                        </td>
                                        <td>
                                            <div class="question-preview fw-bold text-primary" title="<?php echo htmlspecialchars($question['question_text']); ?>">
                                                <?php echo htmlspecialchars($question['question_text']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="option-preview text-muted">
                                                <div><strong class="text-primary">A:</strong> <?php echo htmlspecialchars(substr($question['option_a'], 0, 20)); ?>...</div>
                                                <div><strong class="text-success">B:</strong> <?php echo htmlspecialchars(substr($question['option_b'], 0, 20)); ?>...</div>
                                                <div><strong class="text-warning">C:</strong> <?php echo htmlspecialchars(substr($question['option_c'], 0, 20)); ?>...</div>
                                                <div><strong class="text-danger">D:</strong> <?php echo htmlspecialchars(substr($question['option_d'], 0, 20)); ?>...</div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success fs-6 fw-bold">
                                                <i class="fas fa-check me-1"></i>
                                                <?php echo $question['correct_answer']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark fw-bold">
                                                <?php echo $question['marks']; ?>pt
                                            </span>
                                        </td>
                                        <td>
                                            <span class="subject-badge">
                                                <?php echo htmlspecialchars($question['subject'] ?: 'General'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-outline-info btn-action" onclick="viewQuestion(<?php echo $question['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-primary btn-action" onclick="editQuestion(<?php echo $question['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-action" onclick="deleteQuestion(<?php echo $question['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-question-circle text-muted" style="font-size: 3rem;"></i>
                                        <div class="mt-3 text-muted">
                                            <h6>No questions in the database</h6>
                                            <p class="mb-0">Click "Add Question" to create your first question.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Question Modal -->
    <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addQuestionModalLabel">
                        <i class="fas fa-plus me-2"></i>Add New Question
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addQuestionForm">
                        <div class="mb-3">
                            <label for="questionText" class="form-label">Question Text</label>
                            <textarea class="form-control" id="questionText" name="question_text" rows="3" required placeholder="Enter the question text here..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="optionA" class="form-label">Option A</label>
                                    <input type="text" class="form-control" id="optionA" name="option_a" required placeholder="Option A">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="optionB" class="form-label">Option B</label>
                                    <input type="text" class="form-control" id="optionB" name="option_b" required placeholder="Option B">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="optionC" class="form-label">Option C</label>
                                    <input type="text" class="form-control" id="optionC" name="option_c" required placeholder="Option C">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="optionD" class="form-label">Option D</label>
                                    <input type="text" class="form-control" id="optionD" name="option_d" required placeholder="Option D">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="correctAnswer" class="form-label">Correct Answer</label>
                                    <select class="form-select" id="correctAnswer" name="correct_answer" required>
                                        <option value="">Select correct answer</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="marks" class="form-label">Points</label>
                                    <input type="number" class="form-control" id="marks" name="marks" value="1" min="1" max="10" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="Computer Science" required placeholder="Subject">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="saveQuestion()">
                        <i class="fas fa-save me-2"></i>Save Question
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Question Modal -->
    <div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editQuestionModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Question
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editQuestionForm">
                        <input type="hidden" id="editQuestionId" name="question_id">
                        <div class="mb-3">
                            <label for="editQuestionText" class="form-label">Question Text</label>
                            <textarea class="form-control" id="editQuestionText" name="question_text" rows="3" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editOptionA" class="form-label">Option A</label>
                                    <input type="text" class="form-control" id="editOptionA" name="option_a" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editOptionB" class="form-label">Option B</label>
                                    <input type="text" class="form-control" id="editOptionB" name="option_b" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editOptionC" class="form-label">Option C</label>
                                    <input type="text" class="form-control" id="editOptionC" name="option_c" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editOptionD" class="form-label">Option D</label>
                                    <input type="text" class="form-control" id="editOptionD" name="option_d" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editCorrectAnswer" class="form-label">Correct Answer</label>
                                    <select class="form-select" id="editCorrectAnswer" name="correct_answer" required>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editMarks" class="form-label">Points</label>
                                    <input type="number" class="form-control" id="editMarks" name="marks" min="1" max="10" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="editSubject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="editSubject" name="subject" required>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="updateQuestion()">
                        <i class="fas fa-save me-2"></i>Update Question
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Question Modal -->
    <div class="modal fade" id="viewQuestionModal" tabindex="-1" aria-labelledby="viewQuestionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewQuestionModalLabel">
                        <i class="fas fa-eye me-2"></i>Question Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewQuestionContent">
                    <!-- Content will be populated by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Save new question
        function saveQuestion() {
            const form = document.getElementById('addQuestionForm');
            const formData = new FormData(form);
            formData.append('action', 'add_question');
            
            const saveBtn = document.querySelector('#addQuestionModal .btn-primary');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            saveBtn.disabled = true;
            
            fetch('question_bank.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('✅ Question added successfully!');
                    bootstrap.Modal.getInstance(document.getElementById('addQuestionModal')).hide();
                    form.reset();
                    refreshQuestions();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error saving question');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
        }
        
        // Edit question
        function editQuestion(questionId) {
            const formData = new FormData();
            formData.append('action', 'get_question');
            formData.append('question_id', questionId);
            
            fetch('question_bank.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const question = data.question;
                    document.getElementById('editQuestionId').value = question.id;
                    document.getElementById('editQuestionText').value = question.question_text;
                    document.getElementById('editOptionA').value = question.option_a;
                    document.getElementById('editOptionB').value = question.option_b;
                    document.getElementById('editOptionC').value = question.option_c;
                    document.getElementById('editOptionD').value = question.option_d;
                    document.getElementById('editCorrectAnswer').value = question.correct_answer;
                    document.getElementById('editMarks').value = question.marks;
                    document.getElementById('editSubject').value = question.subject;
                    
                    new bootstrap.Modal(document.getElementById('editQuestionModal')).show();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error loading question');
            });
        }
        
        // Update question
        function updateQuestion() {
            const form = document.getElementById('editQuestionForm');
            const formData = new FormData(form);
            formData.append('action', 'edit_question');
            
            const updateBtn = document.querySelector('#editQuestionModal .btn-primary');
            const originalText = updateBtn.innerHTML;
            updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
            updateBtn.disabled = true;
            
            fetch('question_bank.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('✅ Question updated successfully!');
                    bootstrap.Modal.getInstance(document.getElementById('editQuestionModal')).hide();
                    refreshQuestions();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error updating question');
            })
            .finally(() => {
                updateBtn.innerHTML = originalText;
                updateBtn.disabled = false;
            });
        }
        
        // View question details
        function viewQuestion(questionId) {
            const formData = new FormData();
            formData.append('action', 'get_question');
            formData.append('question_id', questionId);
            
            fetch('question_bank.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const question = data.question;
                    const content = `
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">Question #${question.id}</h6>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">${question.question_text}</h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <strong class="text-primary">A:</strong> ${question.option_a}
                                        </div>
                                        <div class="mb-2">
                                            <strong class="text-success">B:</strong> ${question.option_b}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <strong class="text-warning">C:</strong> ${question.option_c}
                                        </div>
                                        <div class="mb-2">
                                            <strong class="text-danger">D:</strong> ${question.option_d}
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-4">
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check me-1"></i>
                                            Correct Answer: ${question.correct_answer}
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="badge bg-warning text-dark fs-6">
                                            <i class="fas fa-star me-1"></i>
                                            Points: ${question.marks}
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="badge bg-info fs-6">
                                            <i class="fas fa-book me-1"></i>
                                            Subject: ${question.subject}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('viewQuestionContent').innerHTML = content;
                    new bootstrap.Modal(document.getElementById('viewQuestionModal')).show();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error loading question');
            });
        }
        
        // Delete question
        function deleteQuestion(questionId) {
            if (confirm('⚠️ Delete Question\n\nAre you sure you want to delete this question?\n\nThis action cannot be undone.')) {
                const formData = new FormData();
                formData.append('action', 'delete_question');
                formData.append('question_id', questionId);
                
                fetch('question_bank.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('✅ Question deleted successfully!');
                        refreshQuestions();
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Error deleting question');
                });
            }
        }
        
        // Search questions
        function searchQuestions() {
            const searchTerm = document.getElementById('searchInput').value;
            const subjectFilter = document.getElementById('subjectFilter').value;
            
            const formData = new FormData();
            formData.append('action', 'search_questions');
            formData.append('search_term', searchTerm);
            formData.append('subject_filter', subjectFilter);
            
            fetch('question_bank.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    updateQuestionsTable(data.questions);
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error searching questions');
            });
        }
        
        // Update questions table
        function updateQuestionsTable(questions) {
            const tbody = document.getElementById('questionsTableBody');
            
            if (questions.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-search text-muted" style="font-size: 3rem;"></i>
                            <div class="mt-3 text-muted">
                                <h6>No questions match your criteria</h6>
                                <p class="mb-0">Try adjusting your search terms or filters.</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            questions.forEach(question => {
                html += `
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark fw-bold">${question.id}</span>
                        </td>
                        <td>
                            <div class="question-preview fw-bold text-primary" title="${question.question_text}">
                                ${question.question_text}
                            </div>
                        </td>
                        <td>
                            <div class="option-preview text-muted">
                                <div><strong class="text-primary">A:</strong> ${question.option_a.substring(0, 20)}...</div>
                                <div><strong class="text-success">B:</strong> ${question.option_b.substring(0, 20)}...</div>
                                <div><strong class="text-warning">C:</strong> ${question.option_c.substring(0, 20)}...</div>
                                <div><strong class="text-danger">D:</strong> ${question.option_d.substring(0, 20)}...</div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-success fs-6 fw-bold">
                                <i class="fas fa-check me-1"></i>
                                ${question.correct_answer}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-warning text-dark fw-bold">
                                ${question.marks}pt
                            </span>
                        </td>
                        <td>
                            <span class="subject-badge">
                                ${question.subject || 'General'}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-outline-info btn-action" onclick="viewQuestion(${question.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-primary btn-action" onclick="editQuestion(${question.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-action" onclick="deleteQuestion(${question.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Clear search
        function clearSearch() {
            document.getElementById('searchInput').value = '';
            document.getElementById('subjectFilter').value = '';
            refreshQuestions();
        }
        
        // Refresh questions
        function refreshQuestions() {
            location.reload();
        }
        
        // Export questions
        function exportQuestions() {
            if (confirm('Export all questions to CSV format?')) {
                alert('✅ Export started!\n\nAll questions will be exported to questions_' + 
                      new Date().toISOString().split('T')[0] + '.csv');
                // In real implementation, this would trigger CSV download
            }
        }
        
        // Import questions
        function importQuestions() {
            alert('📁 Import Questions\n\nThis feature will allow you to import questions from CSV or Excel files.\n\nComing soon!');
            // In real implementation, this would open file picker
        }
        
        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchQuestions();
            }
        });
        
        // Auto-search on subject filter change
        document.getElementById('subjectFilter').addEventListener('change', searchQuestions);
    </script>
</body>
</html>

<?php
$conn->close();
?>