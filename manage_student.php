<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'edit_student':
                $student_id = intval($_POST['student_id']);
                $name = trim($_POST['name']);
                $roll_number = trim($_POST['roll_number']);
                $email = trim($_POST['email']);
                $class = trim($_POST['class']);
                $section = trim($_POST['section']);
                
                $stmt = $conn->prepare("UPDATE students SET name = ?, roll_number = ?, email = ?, class = ?, section = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $name, $roll_number, $email, $class, $section, $student_id);
                
                if ($stmt->execute()) {
                    $success_message = "Student updated successfully!";
                } else {
                    $error_message = "Error updating student: " . $conn->error;
                }
                $stmt->close();
                break;
                
            case 'assign_exam':
                $student_id = intval($_POST['student_id']);
                $exam_id = intval($_POST['exam_id']);
                
                // Check if already assigned
                $check_stmt = $conn->prepare("SELECT id FROM student_exams WHERE student_id = ? AND exam_id = ?");
                $check_stmt->bind_param("ii", $student_id, $exam_id);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                
                if ($check_result->num_rows == 0) {
                    $assign_stmt = $conn->prepare("INSERT INTO student_exams (student_id, exam_id, assigned_date, status) VALUES (?, ?, NOW(), 'assigned')");
                    $assign_stmt->bind_param("ii", $student_id, $exam_id);
                    
                    if ($assign_stmt->execute()) {
                        $success_message = "Exam assigned successfully!";
                    } else {
                        $error_message = "Error assigning exam: " . $conn->error;
                    }
                    $assign_stmt->close();
                } else {
                    $error_message = "Exam is already assigned to this student.";
                }
                $check_stmt->close();
                break;
                
            case 'remove_exam':
                $student_id = intval($_POST['student_id']);
                $exam_id = intval($_POST['exam_id']);
                
                $remove_stmt = $conn->prepare("DELETE FROM student_exams WHERE student_id = ? AND exam_id = ?");
                $remove_stmt->bind_param("ii", $student_id, $exam_id);
                
                if ($remove_stmt->execute()) {
                    $success_message = "Exam removed from student successfully!";
                } else {
                    $error_message = "Error removing exam: " . $conn->error;
                }
                $remove_stmt->close();
                break;
        }
    }
}

// Get student ID from URL
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : null;

if (!$student_id) {
    header("Location: students_by_class.php?error=Invalid student ID");
    exit();
}

// Get student details
$student_stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student_result = $student_stmt->get_result();

if ($student_result->num_rows == 0) {
    header("Location: students_by_class.php?error=Student not found");
    exit();
}

$student = $student_result->fetch_assoc();

// Get all available exams
$exams_result = $conn->query("SELECT * FROM exams ORDER BY created_at DESC");

// Get assigned exams for this student
$assigned_exams_query = "
    SELECT e.*, se.assigned_date, se.status, se.completed_date,
           COALESCE(r.total_marks, 0) as score,
           COALESCE(r.percentage, 0) as percentage
    FROM exams e 
    JOIN student_exams se ON e.id = se.exam_id 
    LEFT JOIN results r ON e.id = r.exam_id AND se.student_id = r.student_id
    WHERE se.student_id = ? 
    ORDER BY se.assigned_date DESC
";
$assigned_stmt = $conn->prepare($assigned_exams_query);
$assigned_stmt->bind_param("i", $student_id);
$assigned_stmt->execute();
$assigned_exams_result = $assigned_stmt->get_result();

// Get available (unassigned) exams for this student's class
$available_exams_query = "
    SELECT e.* FROM exams e 
    WHERE e.class = ? 
    AND e.id NOT IN (
        SELECT exam_id FROM student_exams WHERE student_id = ?
    )
    ORDER BY e.created_at DESC
";
$available_stmt = $conn->prepare($available_exams_query);
$available_stmt->bind_param("si", $student['class'], $student_id);
$available_stmt->execute();
$available_exams_result = $available_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Student - <?php echo htmlspecialchars($student['name']); ?></title>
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

        .student-profile-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
        }

        .exam-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        .exam-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .exam-card.assigned {
            border-left: 4px solid #28a745;
            background: rgba(40, 167, 69, 0.1);
        }

        .exam-card.available {
            border-left: 4px solid #ffc107;
            background: rgba(255, 193, 7, 0.1);
        }

        .exam-card.completed {
            border-left: 4px solid #17a2b8;
            background: rgba(23, 162, 184, 0.1);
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

        .btn-success-custom {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success-custom:hover {
            background: linear-gradient(45deg, #20c997, #28a745);
            transform: translateY(-2px);
            color: white;
        }

        .btn-danger-custom {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-danger-custom:hover {
            background: linear-gradient(45deg, #e83e8c, #dc3545);
            transform: translateY(-2px);
            color: white;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333 !important;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #667eea;
            color: #333 !important;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-assigned {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .status-completed {
            background: linear-gradient(45deg, #17a2b8, #138496);
        }

        .status-pending {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
        }

        .score-display {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
        }

        .professional-modal {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: none;
        }

        .professional-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            border-radius: 20px 20px 0 0;
        }

        .section-header {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #ffd700;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-graduate me-2"></i>
                Student Management
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="students_by_class.php">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Students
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

        <!-- Student Profile -->
        <div class="glass-container">
            <div class="student-profile-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="header-title mb-3">
                            <i class="fas fa-user-circle me-3"></i>
                            <?php echo htmlspecialchars($student['name']); ?>
                        </h1>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><i class="fas fa-id-card me-2"></i><strong>Roll Number:</strong> <?php echo htmlspecialchars($student['roll_number']); ?></p>
                                <p class="mb-2"><i class="fas fa-envelope me-2"></i><strong>Email:</strong> <?php echo htmlspecialchars($student['email'] ?: 'Not provided'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><i class="fas fa-school me-2"></i><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
                                <p class="mb-2"><i class="fas fa-users me-2"></i><strong>Section:</strong> <?php echo htmlspecialchars($student['section'] ?: 'Not assigned'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-custom btn-lg" data-bs-toggle="modal" data-bs-target="#editStudentModal">
                            <i class="fas fa-edit me-2"></i>
                            Edit Student
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assigned Exams Section -->
        <div class="glass-container">
            <div class="section-header">
                <h3><i class="fas fa-clipboard-check me-2"></i>Assigned Exams</h3>
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="mb-0">Exams currently assigned to this student</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#assignExamModal">
                            <i class="fas fa-plus me-2"></i>
                            Assign Exam
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php if ($assigned_exams_result && $assigned_exams_result->num_rows > 0): ?>
                    <?php while($exam = $assigned_exams_result->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div class="exam-card assigned">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5><?php echo htmlspecialchars($exam['title']); ?></h5>
                                        <span class="status-badge status-<?php echo $exam['status']; ?>">
                                            <?php echo ucfirst($exam['status']); ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="remove_exam">
                                            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                            <input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">
                                            <button type="submit" class="btn btn-danger-custom btn-sm" onclick="return confirm('Remove this exam from student?')">
                                                <i class="fas fa-times me-1"></i>Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                                        <p class="mb-1"><i class="fas fa-clock me-2"></i><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes</p>
                                        <p class="mb-1"><i class="fas fa-calendar me-2"></i><strong>Assigned:</strong> <?php echo date('M d, Y', strtotime($exam['assigned_date'])); ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <?php if ($exam['status'] == 'completed'): ?>
                                            <div class="score-display">
                                                <div class="h4 mb-1"><?php echo $exam['score']; ?>/<?php echo $exam['total_questions']; ?></div>
                                                <div class="small"><?php echo number_format($exam['percentage'], 1); ?>%</div>
                                            </div>
                                        <?php else: ?>
                                            <div class="score-display">
                                                <div class="small text-muted">Not completed</div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="exam-card text-center">
                            <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #ffd700; margin-bottom: 1rem;"></i>
                            <h4>No Exams Assigned</h4>
                            <p class="mb-3">This student doesn't have any assigned exams yet.</p>
                            <button class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#assignExamModal">
                                <i class="fas fa-plus me-2"></i>
                                Assign First Exam
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Available Exams Section -->
        <?php if ($available_exams_result && $available_exams_result->num_rows > 0): ?>
        <div class="glass-container">
            <div class="section-header">
                <h3><i class="fas fa-clipboard-list me-2"></i>Available Exams</h3>
                <p class="mb-0">Exams available for Class <?php echo htmlspecialchars($student['class']); ?> that haven't been assigned yet</p>
            </div>

            <div class="row">
                <?php while($exam = $available_exams_result->fetch_assoc()): ?>
                    <div class="col-md-6">
                        <div class="exam-card available">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5><?php echo htmlspecialchars($exam['title']); ?></h5>
                                    <span class="status-badge status-pending">
                                        Available
                                    </span>
                                </div>
                                <div>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="assign_exam">
                                        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                        <input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">
                                        <button type="submit" class="btn btn-success-custom btn-sm">
                                            <i class="fas fa-plus me-1"></i>Assign
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                            <p class="mb-1"><i class="fas fa-clock me-2"></i><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes</p>
                            <p class="mb-1"><i class="fas fa-question-circle me-2"></i><strong>Questions:</strong> <?php echo $exam['total_questions']; ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Edit Student Modal -->
    <div class="modal fade" id="editStudentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content professional-modal">
                <div class="modal-header professional-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Student Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit_student">
                        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Student Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="roll_number" class="form-label">Roll Number</label>
                                <input type="text" class="form-control" id="roll_number" name="roll_number" value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="class" class="form-label">Class</label>
                                <select class="form-select" id="class" name="class" required>
                                    <option value="6" <?php echo $student['class'] == '6' ? 'selected' : ''; ?>>Class 6</option>
                                    <option value="7" <?php echo $student['class'] == '7' ? 'selected' : ''; ?>>Class 7</option>
                                    <option value="8" <?php echo $student['class'] == '8' ? 'selected' : ''; ?>>Class 8</option>
                                    <option value="9" <?php echo $student['class'] == '9' ? 'selected' : ''; ?>>Class 9</option>
                                    <option value="10" <?php echo $student['class'] == '10' ? 'selected' : ''; ?>>Class 10</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="section" class="form-label">Section</label>
                                <input type="text" class="form-control" id="section" name="section" value="<?php echo htmlspecialchars($student['section']); ?>" placeholder="e.g., A, B, C">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-custom">
                            <i class="fas fa-save me-2"></i>Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assign Exam Modal -->
    <div class="modal fade" id="assignExamModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content professional-modal">
                <div class="modal-header professional-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Assign Exam to Student
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <?php 
                        // Reset the result pointer
                        $available_exams_result->data_seek(0);
                        if ($available_exams_result->num_rows > 0): 
                        ?>
                            <?php while($exam = $available_exams_result->fetch_assoc()): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($exam['title']); ?></h6>
                                            <p class="card-text small">
                                                <strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?><br>
                                                <strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes<br>
                                                <strong>Questions:</strong> <?php echo $exam['total_questions']; ?>
                                            </p>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="assign_exam">
                                                <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                                                <input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">
                                                <button type="submit" class="btn btn-success-custom btn-sm w-100">
                                                    <i class="fas fa-plus me-1"></i>Assign This Exam
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h5>No Available Exams</h5>
                                <p>All available exams for Class <?php echo htmlspecialchars($student['class']); ?> have already been assigned to this student.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>