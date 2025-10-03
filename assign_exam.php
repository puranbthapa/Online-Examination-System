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

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'assign_to_class':
                $exam_id = intval($_POST['exam_id']);
                $class = $_POST['class'];
                $section = $_POST['section'];
                
                // Get all students in the specified class/section
                $students_query = "SELECT id FROM students WHERE class = ?";
                $params = [$class];
                $types = "s";
                
                if (!empty($section)) {
                    $students_query .= " AND section = ?";
                    $params[] = $section;
                    $types .= "s";
                }
                
                $students_stmt = $conn->prepare($students_query);
                $students_stmt->bind_param($types, ...$params);
                $students_stmt->execute();
                $students_result = $students_stmt->get_result();
                
                $assigned_count = 0;
                $already_assigned = 0;
                $errors = 0;
                
                while ($student = $students_result->fetch_assoc()) {
                    // Check if already assigned
                    $check_stmt = $conn->prepare("SELECT id FROM student_exams WHERE student_id = ? AND exam_id = ?");
                    $check_stmt->bind_param("ii", $student['id'], $exam_id);
                    $check_stmt->execute();
                    $check_result = $check_stmt->get_result();
                    
                    if ($check_result->num_rows == 0) {
                        // Assign exam
                        $assign_stmt = $conn->prepare("INSERT INTO student_exams (student_id, exam_id, assigned_date, status) VALUES (?, ?, NOW(), 'assigned')");
                        $assign_stmt->bind_param("ii", $student['id'], $exam_id);
                        
                        if ($assign_stmt->execute()) {
                            $assigned_count++;
                        } else {
                            $errors++;
                        }
                        $assign_stmt->close();
                    } else {
                        $already_assigned++;
                    }
                    $check_stmt->close();
                }
                
                $success_message = "Assignment completed! Assigned to $assigned_count students.";
                if ($already_assigned > 0) {
                    $success_message .= " ($already_assigned already assigned)";
                }
                if ($errors > 0) {
                    $error_message = "$errors errors occurred during assignment.";
                }
                
                $students_stmt->close();
                break;
                
            case 'assign_to_students':
                $exam_id = intval($_POST['exam_id']);
                $student_ids = $_POST['student_ids'] ?? [];
                
                if (empty($student_ids)) {
                    $error_message = "Please select at least one student.";
                    break;
                }
                
                $assigned_count = 0;
                $already_assigned = 0;
                $errors = 0;
                
                foreach ($student_ids as $student_id) {
                    $student_id = intval($student_id);
                    
                    // Check if already assigned
                    $check_stmt = $conn->prepare("SELECT id FROM student_exams WHERE student_id = ? AND exam_id = ?");
                    $check_stmt->bind_param("ii", $student_id, $exam_id);
                    $check_stmt->execute();
                    $check_result = $check_stmt->get_result();
                    
                    if ($check_result->num_rows == 0) {
                        // Assign exam
                        $assign_stmt = $conn->prepare("INSERT INTO student_exams (student_id, exam_id, assigned_date, status) VALUES (?, ?, NOW(), 'assigned')");
                        $assign_stmt->bind_param("ii", $student_id, $exam_id);
                        
                        if ($assign_stmt->execute()) {
                            $assigned_count++;
                        } else {
                            $errors++;
                        }
                        $assign_stmt->close();
                    } else {
                        $already_assigned++;
                    }
                    $check_stmt->close();
                }
                
                $success_message = "Assignment completed! Assigned to $assigned_count students.";
                if ($already_assigned > 0) {
                    $success_message .= " ($already_assigned already assigned)";
                }
                if ($errors > 0) {
                    $error_message = "$errors errors occurred during assignment.";
                }
                break;
                
            case 'remove_assignments':
                $exam_id = intval($_POST['exam_id']);
                $student_ids = $_POST['student_ids'] ?? [];
                
                if (empty($student_ids)) {
                    $error_message = "Please select at least one student.";
                    break;
                }
                
                $removed_count = 0;
                foreach ($student_ids as $student_id) {
                    $student_id = intval($student_id);
                    $remove_stmt = $conn->prepare("DELETE FROM student_exams WHERE student_id = ? AND exam_id = ?");
                    $remove_stmt->bind_param("ii", $student_id, $exam_id);
                    
                    if ($remove_stmt->execute() && $remove_stmt->affected_rows > 0) {
                        $removed_count++;
                    }
                    $remove_stmt->close();
                }
                
                $success_message = "Removed assignments from $removed_count students.";
                break;
        }
    }
}

// Get exam ID from URL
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

// Get all students for the exam's class
$all_students_stmt = $conn->prepare("SELECT * FROM students WHERE class = ? ORDER BY section, name");
$all_students_stmt->bind_param("s", $exam['class']);
$all_students_stmt->execute();
$all_students_result = $all_students_stmt->get_result();

// Get assigned students for this exam
$assigned_students_query = "
    SELECT s.*, se.assigned_date, se.status, 
           COALESCE(r.total_marks, 0) as score,
           COALESCE(r.percentage, 0) as percentage
    FROM students s 
    JOIN student_exams se ON s.id = se.student_id 
    LEFT JOIN results r ON s.id = r.student_id AND se.exam_id = r.exam_id
    WHERE se.exam_id = ? AND s.class = ?
    ORDER BY s.section, s.name
";
$assigned_stmt = $conn->prepare($assigned_students_query);
$assigned_stmt->bind_param("is", $exam_id, $exam['class']);
$assigned_stmt->execute();
$assigned_students_result = $assigned_stmt->get_result();

// Get unassigned students
$unassigned_students_query = "
    SELECT * FROM students 
    WHERE class = ? 
    AND id NOT IN (
        SELECT student_id FROM student_exams WHERE exam_id = ?
    )
    ORDER BY section, name
";
$unassigned_stmt = $conn->prepare($unassigned_students_query);
$unassigned_stmt->bind_param("si", $exam['class'], $exam_id);
$unassigned_stmt->execute();
$unassigned_students_result = $unassigned_stmt->get_result();

// Get unique sections for this class
$sections_result = $conn->query("SELECT DISTINCT section FROM students WHERE class = '{$exam['class']}' ORDER BY section");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Exam - <?php echo htmlspecialchars($exam['title']); ?></title>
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

        .assignment-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
        }

        .student-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-left: 4px solid #28a745;
            transition: all 0.3s ease;
        }

        .student-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .student-card.assigned {
            border-left-color: #28a745;
            background: rgba(40, 167, 69, 0.1);
        }

        .student-card.unassigned {
            border-left-color: #ffc107;
            background: rgba(255, 193, 7, 0.1);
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
            color: white;
        }

        .btn-success-custom {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 12px 30px;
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
            padding: 12px 30px;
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

        .section-header {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #ffd700;
        }

        .stats-row {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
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

        .assignment-tabs {
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 2rem;
        }

        .assignment-tabs .nav-link {
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            padding: 1rem 2rem;
            font-weight: 600;
        }

        .assignment-tabs .nav-link.active {
            color: #ffd700;
            border-bottom-color: #ffd700;
            background: rgba(255, 215, 0, 0.1);
        }

        .assignment-tabs .nav-link:hover {
            color: white;
        }

        .bulk-actions {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-check me-2"></i>
                Exam Assignment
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

        <!-- Exam Header -->
        <div class="glass-container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="header-title">
                        <i class="fas fa-clipboard-check me-3"></i>
                        Assign Exam: <?php echo htmlspecialchars($exam['title']); ?>
                    </h1>
                    <div class="text-light">
                        <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                        <p class="mb-1"><i class="fas fa-school me-2"></i><strong>Class:</strong> <?php echo htmlspecialchars($exam['class']); ?></p>
                        <p class="mb-0"><i class="fas fa-clock me-2"></i><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-row text-center">
                        <div class="row">
                            <div class="col-6">
                                <h3 class="text-success"><?php echo $assigned_students_result->num_rows; ?></h3>
                                <small>Assigned</small>
                            </div>
                            <div class="col-6">
                                <h3 class="text-warning"><?php echo $unassigned_students_result->num_rows; ?></h3>
                                <small>Available</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment Tabs -->
        <div class="glass-container">
            <ul class="nav nav-tabs assignment-tabs" id="assignmentTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="bulk-assign-tab" data-bs-toggle="tab" data-bs-target="#bulk-assign" type="button" role="tab">
                        <i class="fas fa-users me-2"></i>Bulk Assignment
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="individual-assign-tab" data-bs-toggle="tab" data-bs-target="#individual-assign" type="button" role="tab">
                        <i class="fas fa-user me-2"></i>Individual Assignment
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="assigned-students-tab" data-bs-toggle="tab" data-bs-target="#assigned-students" type="button" role="tab">
                        <i class="fas fa-check-circle me-2"></i>Assigned Students
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="assignmentTabsContent">
                <!-- Bulk Assignment Tab -->
                <div class="tab-pane fade show active" id="bulk-assign" role="tabpanel">
                    <div class="assignment-card">
                        <h4><i class="fas fa-users me-2"></i>Assign to Entire Class/Section</h4>
                        <p class="mb-4">Assign this exam to all students in a specific class or section at once.</p>
                        
                        <form method="POST">
                            <input type="hidden" name="action" value="assign_to_class">
                            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-light">Class</label>
                                    <input type="text" class="form-control" name="class" value="<?php echo htmlspecialchars($exam['class']); ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-light">Section (Optional)</label>
                                    <select class="form-select" name="section">
                                        <option value="">All Sections</option>
                                        <?php while($section = $sections_result->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($section['section']); ?>">
                                                Section <?php echo htmlspecialchars($section['section']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success-custom btn-lg">
                                <i class="fas fa-users me-2"></i>
                                Assign to Class
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Individual Assignment Tab -->
                <div class="tab-pane fade" id="individual-assign" role="tabpanel">
                    <div class="assignment-card">
                        <h4><i class="fas fa-user-plus me-2"></i>Available Students</h4>
                        <p class="mb-3">Select individual students to assign this exam to.</p>
                        
                        <?php if ($unassigned_students_result->num_rows > 0): ?>
                            <form method="POST" id="individualAssignForm">
                                <input type="hidden" name="action" value="assign_to_students">
                                <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                                
                                <div class="bulk-actions">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="selectAll()">
                                                <i class="fas fa-check-square me-1"></i>Select All
                                            </button>
                                            <button type="button" class="btn btn-outline-light btn-sm" onclick="selectNone()">
                                                <i class="fas fa-square me-1"></i>Select None
                                            </button>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span id="selectedCount" class="badge bg-info">0 selected</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <?php while($student = $unassigned_students_result->fetch_assoc()): ?>
                                        <div class="col-md-6">
                                            <div class="student-card unassigned">
                                                <div class="form-check">
                                                    <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="<?php echo $student['id']; ?>" id="student_<?php echo $student['id']; ?>">
                                                    <label class="form-check-label" for="student_<?php echo $student['id']; ?>">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <strong><?php echo htmlspecialchars($student['name']); ?></strong><br>
                                                                <small>Roll: <?php echo htmlspecialchars($student['roll_number']); ?> | Section: <?php echo htmlspecialchars($student['section'] ?: 'N/A'); ?></small>
                                                            </div>
                                                            <span class="badge bg-warning">Available</span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn btn-success-custom btn-lg">
                                        <i class="fas fa-plus me-2"></i>
                                        Assign to Selected Students
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="text-center">
                                <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                <h5>All Students Assigned</h5>
                                <p>All students in Class <?php echo htmlspecialchars($exam['class']); ?> have already been assigned this exam.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Assigned Students Tab -->
                <div class="tab-pane fade" id="assigned-students" role="tabpanel">
                    <div class="assignment-card">
                        <h4><i class="fas fa-check-circle me-2"></i>Assigned Students</h4>
                        <p class="mb-3">Students who have been assigned this exam.</p>
                        
                        <?php if ($assigned_students_result->num_rows > 0): ?>
                            <form method="POST" id="removeAssignmentForm">
                                <input type="hidden" name="action" value="remove_assignments">
                                <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                                
                                <div class="bulk-actions">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="selectAllAssigned()">
                                                <i class="fas fa-check-square me-1"></i>Select All
                                            </button>
                                            <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="selectNoneAssigned()">
                                                <i class="fas fa-square me-1"></i>Select None
                                            </button>
                                            <button type="submit" class="btn btn-danger-custom btn-sm" onclick="return confirm('Remove selected assignments?')">
                                                <i class="fas fa-trash me-1"></i>Remove Selected
                                            </button>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span id="selectedAssignedCount" class="badge bg-info">0 selected</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <?php while($student = $assigned_students_result->fetch_assoc()): ?>
                                        <div class="col-md-6">
                                            <div class="student-card assigned">
                                                <div class="form-check">
                                                    <input class="form-check-input assigned-checkbox" type="checkbox" name="student_ids[]" value="<?php echo $student['id']; ?>" id="assigned_<?php echo $student['id']; ?>">
                                                    <label class="form-check-label" for="assigned_<?php echo $student['id']; ?>">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <strong><?php echo htmlspecialchars($student['name']); ?></strong><br>
                                                                <small>Roll: <?php echo htmlspecialchars($student['roll_number']); ?> | Section: <?php echo htmlspecialchars($student['section'] ?: 'N/A'); ?></small><br>
                                                                <small class="text-muted">Assigned: <?php echo date('M d, Y', strtotime($student['assigned_date'])); ?></small>
                                                            </div>
                                                            <div class="text-end">
                                                                <span class="badge bg-<?php echo $student['status'] == 'completed' ? 'success' : ($student['status'] == 'in_progress' ? 'warning' : 'info'); ?>">
                                                                    <?php echo ucfirst($student['status']); ?>
                                                                </span>
                                                                <?php if ($student['status'] == 'completed'): ?>
                                                                    <br><small><?php echo $student['score']; ?>/<?php echo $exam['total_questions']; ?> (<?php echo number_format($student['percentage'], 1); ?>%)</small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="text-center">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h5>No Students Assigned</h5>
                                <p>No students have been assigned this exam yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Individual assignment functions
        function selectAll() {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(cb => cb.checked = true);
            updateSelectedCount();
        }

        function selectNone() {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checked = document.querySelectorAll('.student-checkbox:checked').length;
            document.getElementById('selectedCount').textContent = checked + ' selected';
        }

        // Assigned students functions
        function selectAllAssigned() {
            const checkboxes = document.querySelectorAll('.assigned-checkbox');
            checkboxes.forEach(cb => cb.checked = true);
            updateSelectedAssignedCount();
        }

        function selectNoneAssigned() {
            const checkboxes = document.querySelectorAll('.assigned-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            updateSelectedAssignedCount();
        }

        function updateSelectedAssignedCount() {
            const checked = document.querySelectorAll('.assigned-checkbox:checked').length;
            document.getElementById('selectedAssignedCount').textContent = checked + ' selected';
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Update counts when checkboxes change
            document.querySelectorAll('.student-checkbox').forEach(cb => {
                cb.addEventListener('change', updateSelectedCount);
            });

            document.querySelectorAll('.assigned-checkbox').forEach(cb => {
                cb.addEventListener('change', updateSelectedAssignedCount);
            });

            // Initial count updates
            updateSelectedCount();
            updateSelectedAssignedCount();
        });

        // Form validation
        document.getElementById('individualAssignForm')?.addEventListener('submit', function(e) {
            const checked = document.querySelectorAll('.student-checkbox:checked').length;
            if (checked === 0) {
                e.preventDefault();
                alert('Please select at least one student to assign.');
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>