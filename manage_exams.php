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

// Check if admin is logged in (you might want to add admin authentication)
// For now, we'll allow access without admin check, but you can add it later

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_exam':
                $title = trim($_POST['exam_title']);
                $subject = $_POST['subject'];
                $class = $_POST['class'];
                $duration = intval($_POST['duration']);
                $total_questions = intval($_POST['total_questions']);
                $start_date = $_POST['start_date'];
                $end_date = $_POST['end_date'];
                $instructions = trim($_POST['instructions']);
                $status = $_POST['status'];
                
                $stmt = $conn->prepare("INSERT INTO exams (title, subject, class, duration_minutes, total_questions, start_date, end_date, instructions, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("sssiissss", $title, $subject, $class, $duration, $total_questions, $start_date, $end_date, $instructions, $status);
                
                if ($stmt->execute()) {
                    $success_message = "Exam created successfully!";
                } else {
                    $error_message = "Error creating exam: " . $conn->error;
                }
                $stmt->close();
                break;
                
            case 'update_exam':
                $exam_id = intval($_POST['exam_id']);
                $title = trim($_POST['exam_title']);
                $subject = $_POST['subject'];
                $class = $_POST['class'];
                $duration = intval($_POST['duration']);
                $total_questions = intval($_POST['total_questions']);
                $start_date = $_POST['start_date'];
                $end_date = $_POST['end_date'];
                $instructions = trim($_POST['instructions']);
                $status = $_POST['status'];
                
                $stmt = $conn->prepare("UPDATE exams SET title=?, subject=?, class=?, duration_minutes=?, total_questions=?, start_date=?, end_date=?, instructions=?, status=? WHERE id=?");
                $stmt->bind_param("sssiissssi", $title, $subject, $class, $duration, $total_questions, $start_date, $end_date, $instructions, $status, $exam_id);
                
                if ($stmt->execute()) {
                    $success_message = "Exam updated successfully!";
                } else {
                    $error_message = "Error updating exam: " . $conn->error;
                }
                $stmt->close();
                break;
                
            case 'delete_exam':
                $exam_id = intval($_POST['exam_id']);
                $stmt = $conn->prepare("DELETE FROM exams WHERE id=?");
                $stmt->bind_param("i", $exam_id);
                
                if ($stmt->execute()) {
                    $success_message = "Exam deleted successfully!";
                } else {
                    $error_message = "Error deleting exam: " . $conn->error;
                }
                $stmt->close();
                break;
        }
    }
}

// Get all exams
$exams_result = $conn->query("SELECT * FROM exams ORDER BY created_at DESC");

// Get unique subjects and classes for dropdowns
$subjects_result = $conn->query("SELECT DISTINCT subject FROM questions ORDER BY subject");
$classes_result = $conn->query("SELECT DISTINCT class FROM questions ORDER BY class");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exams - Online Exam System</title>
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

        .exam-card {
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
            padding: 8px 20px;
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

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #667eea;
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-select option {
            background: #333;
            color: white;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-active {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .status-inactive {
            background: linear-gradient(45deg, #6c757d, #495057);
        }

        .status-scheduled {
            background: linear-gradient(45deg, #007bff, #0056b3);
        }

        /* Professional Modal Styling */
        .professional-modal {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: none;
            overflow: hidden;
        }

        .professional-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            border-radius: 0;
        }

        .modal-title-wrapper {
            display: flex;
            align-items: center;
        }

        .modal-title-wrapper h4 {
            font-weight: 600;
            font-size: 1.4rem;
        }

        .btn-close-professional {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 35px;
            height: 35px;
            opacity: 1;
            filter: none;
        }

        .btn-close-professional:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .professional-body {
            padding: 2rem;
            background: #f8f9fa;
        }

        .form-section {
            background: white;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .section-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1rem 1.5rem;
            border-bottom: 2px solid #dee2e6;
            display: flex;
            align-items: center;
        }

        .section-title {
            margin: 0;
            font-weight: 600;
            color: #495057;
            font-size: 1rem;
        }

        .section-content {
            padding: 1.5rem;
        }

        .professional-label {
            font-weight: 600;
            color: #343a40;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .professional-input, .professional-select, .professional-textarea {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #ffffff;
            color: #495057 !important;
        }

        .professional-input:focus, .professional-select:focus, .professional-textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
            background: #ffffff;
            color: #495057 !important;
        }

        .professional-textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Fix placeholder and option colors */
        .professional-input::placeholder, .professional-textarea::placeholder {
            color: #6c757d !important;
            opacity: 0.7;
        }

        .professional-select option {
            background: #ffffff;
            color: #495057;
        }

        .professional-select:invalid {
            color: #6c757d;
        }

        .input-group-text {
            background: #667eea;
            color: white;
            border: 2px solid #667eea;
            font-weight: 500;
        }

        .form-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.5rem;
            font-style: italic;
        }

        .professional-footer {
            background: #ffffff;
            border-top: 2px solid #dee2e6;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-2px);
        }

        /* Modal Animation Enhancement */
        .modal.fade .modal-dialog {
            transform: translate(0, -100px) scale(0.9);
            transition: all 0.3s ease-out;
        }

        .modal.show .modal-dialog {
            transform: translate(0, 0) scale(1);
        }

        /* Professional Header Section */
        .professional-header-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 2rem;
        }

        .header-icon-wrapper {
            background: rgba(255, 255, 255, 0.2);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-create-exam {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-create-exam:hover {
            background: linear-gradient(135deg, #20c997, #28a745);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
            color: white;
        }

        /* Enhanced Exam Cards */
        .exam-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1.5rem;
            padding: 2rem;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .exam-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .exam-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.2);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Enhanced Buttons */
        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-custom:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .btn-danger-custom {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .btn-danger-custom:hover {
            background: linear-gradient(45deg, #e83e8c, #dc3545);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
            color: white;
        }

        .btn-info {
            background: linear-gradient(45deg, #17a2b8, #138496);
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-info:hover {
            background: linear-gradient(45deg, #138496, #17a2b8);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(23, 162, 184, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-warning {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-warning:hover {
            background: linear-gradient(45deg, #fd7e14, #ffc107);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .professional-body {
                padding: 1rem;
            }
            
            .section-content {
                padding: 1rem;
            }
            
            .modal-xl {
                max-width: 95%;
            }

            .professional-header-section {
                padding: 1.5rem;
            }

            .main-title {
                font-size: 2rem;
            }

            .header-icon-wrapper {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }

            .btn-create-exam {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                Online Exam System - Admin
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Admin
                </a>
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home me-1"></i>
                    Home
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
            <!-- Professional Header Section -->
            <div class="professional-header-section mb-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="header-title d-flex align-items-center">
                            <div class="header-icon-wrapper me-3">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div>
                                <span class="main-title">Exam Management</span>
                                <small class="d-block text-light mt-1 opacity-75">Create, edit, and manage examinations</small>
                            </div>
                        </h1>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="btn-group" role="group">
                            <a href="bulk_questions.php" class="btn btn-warning btn-lg me-2">
                                <i class="fas fa-file-excel me-2"></i>
                                Bulk Questions
                            </a>
                            <button class="btn btn-create-exam btn-lg" data-bs-toggle="modal" data-bs-target="#createExamModal">
                                <i class="fas fa-plus-circle me-2"></i>
                                Create New Exam
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exams List -->
            <div class="row">
                <?php if ($exams_result && $exams_result->num_rows > 0): ?>
                    <?php while($exam = $exams_result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="exam-card">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="mb-0"><?php echo htmlspecialchars($exam['title']); ?></h5>
                                    <span class="status-badge status-<?php echo strtolower($exam['status']); ?>">
                                        <?php echo ucfirst($exam['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="mb-3">
                                    <p class="mb-1"><i class="fas fa-book me-2"></i><strong>Subject:</strong> <?php echo htmlspecialchars($exam['subject']); ?></p>
                                    <p class="mb-1"><i class="fas fa-school me-2"></i><strong>Class:</strong> <?php echo htmlspecialchars($exam['class']); ?></p>
                                    <p class="mb-1"><i class="fas fa-clock me-2"></i><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes</p>
                                    <p class="mb-1"><i class="fas fa-question-circle me-2"></i><strong>Questions:</strong> <?php echo $exam['total_questions']; ?></p>
                                </div>

                                <div class="mb-3">
                                    <p class="mb-1"><i class="fas fa-calendar-start me-2"></i><strong>Start:</strong> <?php echo date('M d, Y H:i', strtotime($exam['start_date'])); ?></p>
                                    <p class="mb-1"><i class="fas fa-calendar-times me-2"></i><strong>End:</strong> <?php echo date('M d, Y H:i', strtotime($exam['end_date'])); ?></p>
                                </div>

                                <div class="d-flex gap-2 mb-2">
                                    <a href="manage_questions.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-info btn-sm flex-fill">
                                        <i class="fas fa-question-circle me-1"></i>Questions
                                    </a>
                                    <a href="assign_exam.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-success-custom btn-sm flex-fill">
                                        <i class="fas fa-user-check me-1"></i>Assign
                                    </a>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-custom btn-sm flex-fill" onclick="editExam(<?php echo htmlspecialchars(json_encode($exam)); ?>)">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger-custom btn-sm flex-fill" onclick="deleteExam(<?php echo $exam['id']; ?>, '<?php echo htmlspecialchars($exam['title']); ?>')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="exam-card text-center">
                            <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #ffd700; margin-bottom: 1rem;"></i>
                            <h4>No Exams Created Yet</h4>
                            <p class="mb-3">Create your first exam to get started with managing examinations.</p>
                            <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#createExamModal">
                                <i class="fas fa-plus me-2"></i>
                                Create First Exam
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Create/Edit Exam Modal -->
    <div class="modal fade" id="createExamModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content professional-modal">
                <div class="modal-header professional-header">
                    <div class="modal-title-wrapper">
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        <h4 class="modal-title mb-0" id="modalTitle">Create New Exam</h4>
                    </div>
                    <button type="button" class="btn-close btn-close-professional" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="examForm">
                    <div class="modal-body professional-body">
                        <input type="hidden" name="action" value="create_exam" id="formAction">
                        <input type="hidden" name="exam_id" id="examId">
                        
                        <!-- Section 1: Basic Information -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-info-circle me-2"></i>
                                <h6 class="section-title">Basic Information</h6>
                            </div>
                            <div class="section-content">
                                <div class="row">
                                    <div class="col-md-12 mb-4">
                                        <label for="exam_title" class="form-label professional-label">
                                            <i class="fas fa-heading me-2"></i>Exam Title
                                        </label>
                                        <input type="text" class="form-control professional-input" id="exam_title" name="exam_title" required placeholder="e.g., Mid-term Mathematics Exam">
                                        <div class="form-text">Enter a descriptive title for your exam</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="subject" class="form-label professional-label">
                                            <i class="fas fa-book me-2"></i>Subject
                                        </label>
                                        <select class="form-select professional-select" id="subject" name="subject" required>
                                            <option value="">Choose Subject</option>
                                            <?php 
                                            $subjects_result->data_seek(0);
                                            while($subject = $subjects_result->fetch_assoc()): 
                                            ?>
                                                <option value="<?php echo htmlspecialchars($subject['subject']); ?>">
                                                    <?php echo htmlspecialchars($subject['subject']); ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="class" class="form-label professional-label">
                                            <i class="fas fa-school me-2"></i>Class
                                        </label>
                                        <select class="form-select professional-select" id="class" name="class" required>
                                            <option value="">Choose Class</option>
                                            <?php 
                                            $classes_result->data_seek(0);
                                            while($class = $classes_result->fetch_assoc()): 
                                            ?>
                                                <option value="<?php echo htmlspecialchars($class['class']); ?>">
                                                    Class <?php echo htmlspecialchars($class['class']); ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Exam Configuration -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-cogs me-2"></i>
                                <h6 class="section-title">Exam Configuration</h6>
                            </div>
                            <div class="section-content">
                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <label for="duration" class="form-label professional-label">
                                            <i class="fas fa-clock me-2"></i>Duration
                                        </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control professional-input" id="duration" name="duration" required min="1" max="300" value="20">
                                            <span class="input-group-text">minutes</span>
                                        </div>
                                        <div class="form-text">1-300 minutes allowed</div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <label for="total_questions" class="form-label professional-label">
                                            <i class="fas fa-question-circle me-2"></i>Questions
                                        </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control professional-input" id="total_questions" name="total_questions" required min="1" max="100" value="10">
                                            <span class="input-group-text">total</span>
                                        </div>
                                        <div class="form-text">1-100 questions allowed</div>
                                    </div>
                                    <div class="col-md-4 mb-4">
                                        <label for="status" class="form-label professional-label">
                                            <i class="fas fa-toggle-on me-2"></i>Status
                                        </label>
                                        <select class="form-select professional-select" id="status" name="status" required>
                                            <option value="active">🟢 Active</option>
                                            <option value="inactive">🔴 Inactive</option>
                                            <option value="scheduled">🟡 Scheduled</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Schedule -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <h6 class="section-title">Schedule</h6>
                            </div>
                            <div class="section-content">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="start_date" class="form-label professional-label">
                                            <i class="fas fa-play me-2"></i>Start Date & Time
                                        </label>
                                        <input type="datetime-local" class="form-control professional-input" id="start_date" name="start_date" required>
                                        <div class="form-text">When exam becomes available</div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="end_date" class="form-label professional-label">
                                            <i class="fas fa-stop me-2"></i>End Date & Time
                                        </label>
                                        <input type="datetime-local" class="form-control professional-input" id="end_date" name="end_date" required>
                                        <div class="form-text">When exam closes</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Instructions -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-list-alt me-2"></i>
                                <h6 class="section-title">Instructions</h6>
                            </div>
                            <div class="section-content">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="instructions" class="form-label professional-label">
                                            <i class="fas fa-edit me-2"></i>Exam Instructions
                                        </label>
                                        <textarea class="form-control professional-textarea" id="instructions" name="instructions" rows="5" placeholder="Enter detailed instructions for students taking this exam...&#10;&#10;Example:&#10;• Read all questions carefully&#10;• Choose the best answer for each question&#10;• You cannot go back once you submit&#10;• Ensure stable internet connection"></textarea>
                                        <div class="form-text">Provide clear guidance for students</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer professional-footer">
                        <button type="button" class="btn btn-outline-secondary btn-lg me-2" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="fas fa-save me-2"></i>Create Exam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the exam "<span id="deleteExamTitle"></span>"?</p>
                    <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_exam">
                        <input type="hidden" name="exam_id" id="deleteExamId">
                        <button type="submit" class="btn btn-danger-custom">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set default dates (current date for start, 1 week later for end)
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const startDate = new Date(now.getTime() + 24 * 60 * 60 * 1000); // Tomorrow
            const endDate = new Date(startDate.getTime() + 7 * 24 * 60 * 60 * 1000); // 1 week later
            
            document.getElementById('start_date').value = startDate.toISOString().slice(0, 16);
            document.getElementById('end_date').value = endDate.toISOString().slice(0, 16);
        });

        function editExam(exam) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2 text-warning"></i>Edit Exam';
            document.getElementById('formAction').value = 'update_exam';
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Update Exam';
            document.getElementById('examId').value = exam.id;
            
            document.getElementById('exam_title').value = exam.title;
            document.getElementById('subject').value = exam.subject;
            document.getElementById('class').value = exam.class;
            document.getElementById('duration').value = exam.duration_minutes;
            document.getElementById('total_questions').value = exam.total_questions;
            document.getElementById('start_date').value = exam.start_date.replace(' ', 'T');
            document.getElementById('end_date').value = exam.end_date.replace(' ', 'T');
            document.getElementById('status').value = exam.status;
            document.getElementById('instructions').value = exam.instructions || '';
            
            new bootstrap.Modal(document.getElementById('createExamModal')).show();
        }

        function deleteExam(examId, examTitle) {
            document.getElementById('deleteExamId').value = examId;
            document.getElementById('deleteExamTitle').textContent = examTitle;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Reset form when modal is closed
        document.getElementById('createExamModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle me-2 text-primary"></i>Create New Exam';
            document.getElementById('formAction').value = 'create_exam';
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Create Exam';
            document.getElementById('examForm').reset();
            
            // Reset default dates
            const now = new Date();
            const startDate = new Date(now.getTime() + 24 * 60 * 60 * 1000);
            const endDate = new Date(startDate.getTime() + 7 * 24 * 60 * 60 * 1000);
            
            document.getElementById('start_date').value = startDate.toISOString().slice(0, 16);
            document.getElementById('end_date').value = endDate.toISOString().slice(0, 16);
        });
    </script>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>