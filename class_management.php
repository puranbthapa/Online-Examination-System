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
            case 'bulk_assign_exam':
                $exam_id = intval($_POST['exam_id']);
                $class = $_POST['class'];
                $section = $_POST['section'] ?? '';
                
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
                        $assign_stmt->execute();
                        $assigned_count++;
                        $assign_stmt->close();
                    } else {
                        $already_assigned++;
                    }
                    $check_stmt->close();
                }
                
                $success_message = "Bulk assignment completed! Assigned to $assigned_count students.";
                if ($already_assigned > 0) {
                    $success_message .= " ($already_assigned already assigned)";
                }
                
                $students_stmt->close();
                break;
        }
    }
}

// Get class statistics
$class_stats_query = "
    SELECT 
        s.class,
        s.section,
        COUNT(DISTINCT s.id) as total_students,
        COUNT(DISTINCT se.id) as total_assignments,
        COUNT(DISTINCT CASE WHEN se.status = 'completed' THEN se.id END) as completed_assignments,
        COUNT(DISTINCT e.id) as available_exams
    FROM students s
    LEFT JOIN student_exams se ON s.id = se.student_id
    LEFT JOIN exams e ON s.class = e.class
    GROUP BY s.class, s.section
    ORDER BY s.class, s.section
";

$class_stats_result = $conn->query($class_stats_query);

// Get all classes and sections
$classes_query = "SELECT DISTINCT class FROM students ORDER BY class";
$classes_result = $conn->query($classes_query);

// Get all exams
$exams_query = "SELECT * FROM exams ORDER BY class, title";
$exams_result = $conn->query($exams_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Management - Online Exam System</title>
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

        .class-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
            transition: all 0.3s ease;
        }

        .class-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            color: white;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #ffd700;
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

        .bulk-assignment-card {
            background: rgba(40, 167, 69, 0.15);
            border: 2px solid rgba(40, 167, 69, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .quick-stats {
            background: rgba(255, 255, 255, 0.05);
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
                <i class="fas fa-school me-2"></i>
                Class Management
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="manage_exams.php">
                    <i class="fas fa-clipboard-list me-1"></i>
                    Manage Exams
                </a>
                <a class="nav-link" href="students_by_class.php">
                    <i class="fas fa-users me-1"></i>
                    Students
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

        <!-- Page Header -->
        <div class="glass-container">
            <h1 class="header-title">
                <i class="fas fa-school me-3"></i>
                Class Management Dashboard
            </h1>
            <p class="text-center text-light mb-0">Manage class-wise exam assignments and view student statistics</p>
        </div>

        <!-- Bulk Assignment Section -->
        <div class="glass-container">
            <div class="bulk-assignment-card">
                <h3><i class="fas fa-users-cog me-2"></i>Bulk Exam Assignment</h3>
                <p class="mb-4">Assign exams to entire classes or specific sections at once.</p>
                
                <form method="POST" id="bulkAssignForm">
                    <input type="hidden" name="action" value="bulk_assign_exam">
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-light">Select Exam</label>
                            <select class="form-select" name="exam_id" required>
                                <option value="">Choose an exam...</option>
                                <?php while($exam = $exams_result->fetch_assoc()): ?>
                                    <option value="<?php echo $exam['id']; ?>">
                                        <?php echo htmlspecialchars($exam['title']); ?> (Class <?php echo htmlspecialchars($exam['class']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-light">Select Class</label>
                            <select class="form-select" name="class" id="classSelect" required>
                                <option value="">Choose a class...</option>
                                <?php while($class = $classes_result->fetch_assoc()): ?>
                                    <option value="<?php echo htmlspecialchars($class['class']); ?>">
                                        Class <?php echo htmlspecialchars($class['class']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-light">Section (Optional)</label>
                            <select class="form-select" name="section" id="sectionSelect">
                                <option value="">All Sections</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-success-custom btn-lg">
                            <i class="fas fa-users me-2"></i>
                            Assign to Class/Section
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Class Statistics -->
        <div class="glass-container">
            <h3 class="text-light mb-4">
                <i class="fas fa-chart-bar me-2"></i>
                Class Statistics
            </h3>
            
            <div class="row">
                <?php while($stat = $class_stats_result->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="class-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">Class <?php echo htmlspecialchars($stat['class']); ?></h5>
                                    <p class="mb-0 text-muted">
                                        <?php echo $stat['section'] ? 'Section ' . htmlspecialchars($stat['section']) : 'All Sections'; ?>
                                    </p>
                                </div>
                                <span class="badge bg-primary"><?php echo $stat['total_students']; ?> Students</span>
                            </div>
                            
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stats-card">
                                        <div class="stats-number"><?php echo $stat['total_assignments']; ?></div>
                                        <small>Assignments</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stats-card">
                                        <div class="stats-number"><?php echo $stat['completed_assignments']; ?></div>
                                        <small>Completed</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stats-card">
                                        <div class="stats-number"><?php echo $stat['available_exams']; ?></div>
                                        <small>Exams</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <div class="d-flex gap-2">
                                    <a href="students_by_class.php?class=<?php echo urlencode($stat['class']); ?><?php echo $stat['section'] ? '&section=' . urlencode($stat['section']) : ''; ?>" class="btn btn-custom btn-sm flex-fill">
                                        <i class="fas fa-users me-1"></i>View Students
                                    </a>
                                    <a href="class_exam_results.php?class=<?php echo urlencode($stat['class']); ?><?php echo $stat['section'] ? '&section=' . urlencode($stat['section']) : ''; ?>" class="btn btn-custom btn-sm flex-fill">
                                        <i class="fas fa-chart-line me-1"></i>Results
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="glass-container">
            <h3 class="text-light mb-4">
                <i class="fas fa-bolt me-2"></i>
                Quick Actions
            </h3>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="manage_exams.php" class="btn btn-custom w-100">
                        <i class="fas fa-plus me-2"></i>
                        Create New Exam
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="students_by_class.php" class="btn btn-custom w-100">
                        <i class="fas fa-user-plus me-2"></i>
                        Add Students
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="bulk_questions.php" class="btn btn-custom w-100">
                        <i class="fas fa-upload me-2"></i>
                        Import Questions
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <button class="btn btn-custom w-100" onclick="exportClassReport()">
                        <i class="fas fa-download me-2"></i>
                        Export Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load sections when class is selected
        document.getElementById('classSelect').addEventListener('change', function() {
            const selectedClass = this.value;
            const sectionSelect = document.getElementById('sectionSelect');
            
            // Clear existing sections
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if (selectedClass) {
                // Fetch sections for the selected class
                fetch('get_sections.php?class=' + encodeURIComponent(selectedClass))
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section;
                            option.textContent = `Section ${section}`;
                            sectionSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error loading sections:', error));
            }
        });

        // Form validation
        document.getElementById('bulkAssignForm').addEventListener('submit', function(e) {
            const examId = document.querySelector('[name="exam_id"]').value;
            const classValue = document.querySelector('[name="class"]').value;
            
            if (!examId || !classValue) {
                e.preventDefault();
                alert('Please select both an exam and a class.');
                return;
            }
            
            if (!confirm('Are you sure you want to assign this exam to the selected class/section?')) {
                e.preventDefault();
            }
        });

        // Export class report
        function exportClassReport() {
            window.open('export_class_report.php', '_blank');
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>