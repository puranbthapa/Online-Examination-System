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

// Get exam ID from URL parameter if provided
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : null;
$exam = null;

if ($exam_id) {
    $exam_stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
    $exam_stmt->bind_param("i", $exam_id);
    $exam_stmt->execute();
    $exam_result = $exam_stmt->get_result();
    if ($exam_result->num_rows > 0) {
        $exam = $exam_result->fetch_assoc();
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'import_excel':
                if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {
                    $allowed_types = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
                    $file_type = $_FILES['excel_file']['type'];
                    $file_extension = pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION);
                    
                    if (in_array($file_extension, ['csv', 'xlsx', 'xls'])) {
                        $target_dir = "uploads/";
                        if (!file_exists($target_dir)) {
                            mkdir($target_dir, 0777, true);
                        }
                        
                        $target_file = $target_dir . "questions_" . time() . "." . $file_extension;
                        
                        if (move_uploaded_file($_FILES['excel_file']['tmp_name'], $target_file)) {
                            $import_result = importQuestionsFromFile($target_file, $conn, $exam_id);
                            if ($import_result['success']) {
                                $success_message = $import_result['message'];
                            } else {
                                $error_message = $import_result['message'];
                            }
                            unlink($target_file); // Clean up uploaded file
                        } else {
                            $error_message = "Error uploading file.";
                        }
                    } else {
                        $error_message = "Please upload a valid Excel file (.xlsx, .xls) or CSV file.";
                    }
                } else {
                    $error_message = "Please select a file to upload.";
                }
                break;
        }
    }
}

function importQuestionsFromFile($file_path, $conn, $exam_id = null) {
    $extension = pathinfo($file_path, PATHINFO_EXTENSION);
    $imported_count = 0;
    $errors = [];
    
    try {
        if ($extension == 'csv') {
            $data = parseCsvFile($file_path);
        } else {
            // For Excel files, we'll use a simple CSV conversion approach
            $error_msg = "Excel files (.xlsx, .xls) require additional libraries. Please use CSV format for now.";
            return ['success' => false, 'message' => $error_msg];
        }
        
        foreach ($data as $row_num => $row) {
            if ($row_num == 0) continue; // Skip header row
            
            // Expected columns: Question, Option A, Option B, Option C, Option D, Correct Answer, Subject, Class, Difficulty, Marks
            if (count($row) < 10) {
                $errors[] = "Row " . ($row_num + 1) . ": Insufficient columns";
                continue;
            }
            
            $question_text = trim($row[0]);
            $option_a = trim($row[1]);
            $option_b = trim($row[2]);
            $option_c = trim($row[3]);
            $option_d = trim($row[4]);
            $correct_answer = strtoupper(trim($row[5]));
            $subject = trim($row[6]);
            $class = trim($row[7]);
            $difficulty = strtolower(trim($row[8]));
            $marks = intval($row[9]);
            
            // Validate data
            if (empty($question_text) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d)) {
                $errors[] = "Row " . ($row_num + 1) . ": Missing question or options";
                continue;
            }
            
            if (!in_array($correct_answer, ['A', 'B', 'C', 'D'])) {
                $errors[] = "Row " . ($row_num + 1) . ": Invalid correct answer (must be A, B, C, or D)";
                continue;
            }
            
            if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
                $difficulty = 'medium'; // Default
            }
            
            if ($marks < 1 || $marks > 10) {
                $marks = 1; // Default
            }
            
            // Insert question
            $stmt = $conn->prepare("INSERT INTO questions (subject, class, question_text, option_a, option_b, option_c, option_d, correct_answer, marks, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssii", $subject, $class, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks, $difficulty);
            
            if ($stmt->execute()) {
                $question_id = $conn->insert_id;
                $imported_count++;
                
                // If exam_id is provided, link to exam
                if ($exam_id) {
                    $link_stmt = $conn->prepare("INSERT IGNORE INTO exam_questions (exam_id, question_id, question_order) VALUES (?, ?, ?)");
                    $order = $imported_count;
                    $link_stmt->bind_param("iii", $exam_id, $question_id, $order);
                    $link_stmt->execute();
                    $link_stmt->close();
                }
            } else {
                $errors[] = "Row " . ($row_num + 1) . ": Database error - " . $conn->error;
            }
            $stmt->close();
        }
        
        $message = "Successfully imported $imported_count questions.";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(", ", array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= " and " . (count($errors) - 5) . " more...";
            }
        }
        
        return ['success' => $imported_count > 0, 'message' => $message];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error processing file: ' . $e->getMessage()];
    }
}

function parseCsvFile($file_path) {
    $data = [];
    if (($handle = fopen($file_path, "r")) !== FALSE) {
        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $data[] = $row;
        }
        fclose($handle);
    }
    return $data;
}

// Export functionality
if (isset($_GET['export'])) {
    $export_type = $_GET['export'];
    $filter_subject = isset($_GET['subject']) ? $_GET['subject'] : '';
    $filter_class = isset($_GET['class']) ? $_GET['class'] : '';
    
    if ($export_type == 'csv') {
        exportQuestionsToCSV($conn, $filter_subject, $filter_class, $exam_id);
        exit();
    } elseif ($export_type == 'template') {
        downloadTemplate();
        exit();
    }
}

function exportQuestionsToCSV($conn, $subject = '', $class = '', $exam_id = null) {
    $filename = "questions_export_" . date('Y-m-d_H-i-s') . ".csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // CSV Header
    fputcsv($output, ['Question', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer', 'Subject', 'Class', 'Difficulty', 'Marks']);
    
    // Build query based on filters
    if ($exam_id) {
        $query = "SELECT q.* FROM questions q JOIN exam_questions eq ON q.id = eq.question_id WHERE eq.exam_id = ? ORDER BY eq.question_order";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $exam_id);
    } else {
        $where_conditions = [];
        $params = [];
        $types = "";
        
        if (!empty($subject)) {
            $where_conditions[] = "subject = ?";
            $params[] = $subject;
            $types .= "s";
        }
        
        if (!empty($class)) {
            $where_conditions[] = "class = ?";
            $params[] = $class;
            $types .= "s";
        }
        
        $query = "SELECT * FROM questions";
        if (!empty($where_conditions)) {
            $query .= " WHERE " . implode(" AND ", $where_conditions);
        }
        $query .= " ORDER BY subject, class, created_at";
        
        $stmt = $conn->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['question_text'],
            $row['option_a'],
            $row['option_b'],
            $row['option_c'],
            $row['option_d'],
            $row['correct_answer'],
            $row['subject'],
            $row['class'],
            $row['difficulty'],
            $row['marks']
        ]);
    }
    
    fclose($output);
    $stmt->close();
}

function downloadTemplate() {
    $filename = "question_template.csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // CSV Header
    fputcsv($output, ['Question', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer', 'Subject', 'Class', 'Difficulty', 'Marks']);
    
    // Sample data
    fputcsv($output, [
        'What is the capital of India?',
        'Mumbai',
        'New Delhi',
        'Kolkata',
        'Chennai',
        'B',
        'Geography',
        '8',
        'easy',
        '1'
    ]);
    
    fputcsv($output, [
        'Which planet is known as the Red Planet?',
        'Venus',
        'Mars',
        'Jupiter',
        'Saturn',
        'B',
        'Science',
        '8',
        'medium',
        '2'
    ]);
    
    fclose($output);
}

// Get subjects and classes for filters
$subjects_result = $conn->query("SELECT DISTINCT subject FROM questions ORDER BY subject");
$classes_result = $conn->query("SELECT DISTINCT class FROM questions ORDER BY class");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Question Management - Online Exam System</title>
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

        .feature-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px 30px;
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
            color: white;
            text-decoration: none;
        }

        .btn-success-custom {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-success-custom:hover {
            background: linear-gradient(45deg, #20c997, #28a745);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .btn-warning-custom {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-warning-custom:hover {
            background: linear-gradient(45deg, #fd7e14, #ffc107);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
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

        .upload-area {
            border: 3px dashed rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .upload-area:hover {
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.05);
        }

        .instructions-card {
            background: rgba(255, 193, 7, 0.1);
            border-left: 4px solid #ffc107;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }

        .format-table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            overflow: hidden;
        }

        .format-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .format-table td, .format-table th {
            padding: 0.75rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-file-excel me-2"></i>
                Bulk Question Management
            </a>
            <div class="navbar-nav ms-auto">
                <?php if ($exam): ?>
                <a class="nav-link" href="manage_questions.php?exam_id=<?php echo $exam['id']; ?>">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Questions
                </a>
                <?php endif; ?>
                <a class="nav-link" href="manage_exams.php">
                    <i class="fas fa-cogs me-1"></i>
                    Manage Exams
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
            <h1 class="header-title">
                <i class="fas fa-upload me-3"></i>
                Bulk Question Management
            </h1>

            <?php if ($exam): ?>
            <div class="alert alert-info text-center mb-4">
                <i class="fas fa-info-circle me-2"></i>
                Managing questions for: <strong><?php echo htmlspecialchars($exam['title']); ?></strong>
                (<?php echo htmlspecialchars($exam['subject']); ?> - Class <?php echo htmlspecialchars($exam['class']); ?>)
            </div>
            <?php endif; ?>

            <!-- Import Section -->
            <div class="feature-card">
                <div class="row">
                    <div class="col-md-8">
                        <h3><i class="fas fa-file-import me-2"></i>Import Questions</h3>
                        <p class="mb-3">Upload an Excel file or CSV with multiple questions to quickly populate your question bank.</p>
                        
                        <form method="POST" enctype="multipart/form-data" id="importForm">
                            <input type="hidden" name="action" value="import_excel">
                            <div class="upload-area mb-3">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-light"></i>
                                <h5>Choose Excel/CSV File</h5>
                                <p>Drag and drop or click to select</p>
                                <input type="file" class="form-control" name="excel_file" accept=".csv,.xlsx,.xls" required style="position: absolute; opacity: 0; width: 100%; height: 100%; cursor: pointer;">
                            </div>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-upload me-2"></i>Import Questions
                            </button>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <h5><i class="fas fa-download me-2"></i>Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="?export=template" class="btn btn-warning-custom">
                                <i class="fas fa-file-download me-2"></i>Download Template
                            </a>
                            <a href="#format-guide" class="btn btn-outline-light">
                                <i class="fas fa-question-circle me-2"></i>View Format Guide
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Export Section -->
            <div class="feature-card">
                <h3><i class="fas fa-file-export me-2"></i>Export Questions</h3>
                <p class="mb-3">Export existing questions to Excel/CSV format for backup or sharing.</p>
                
                <form method="GET" class="row align-items-end">
                    <input type="hidden" name="export" value="csv">
                    <?php if ($exam_id): ?>
                        <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                    <?php endif; ?>
                    
                    <?php if (!$exam_id): ?>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-light">Filter by Subject</label>
                        <select name="subject" class="form-select">
                            <option value="">All Subjects</option>
                            <?php while($subject = $subjects_result->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($subject['subject']); ?>">
                                    <?php echo htmlspecialchars($subject['subject']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-light">Filter by Class</label>
                        <select name="class" class="form-select">
                            <option value="">All Classes</option>
                            <?php while($class = $classes_result->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($class['class']); ?>">
                                    Class <?php echo htmlspecialchars($class['class']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-success-custom w-100">
                            <i class="fas fa-download me-2"></i>Export to CSV
                        </button>
                    </div>
                </form>
            </div>

            <!-- Format Guide -->
            <div class="feature-card" id="format-guide">
                <h3><i class="fas fa-info-circle me-2"></i>Format Guide</h3>
                
                <div class="instructions-card">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Important Instructions</h5>
                    <ul class="mb-0">
                        <li>Use CSV format for best compatibility</li>
                        <li>First row should contain column headers (will be skipped during import)</li>
                        <li>Correct Answer must be exactly A, B, C, or D</li>
                        <li>Difficulty must be: easy, medium, or hard</li>
                        <li>Marks should be between 1 and 10</li>
                        <li>All question and option fields are required</li>
                    </ul>
                </div>

                <h5><i class="fas fa-table me-2"></i>Required Columns</h5>
                <div class="table-responsive">
                    <table class="table format-table">
                        <thead>
                            <tr>
                                <th>Column</th>
                                <th>Description</th>
                                <th>Example</th>
                                <th>Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Question</strong></td>
                                <td>The question text</td>
                                <td>What is the capital of India?</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Option A</strong></td>
                                <td>First answer choice</td>
                                <td>Mumbai</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Option B</strong></td>
                                <td>Second answer choice</td>
                                <td>New Delhi</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Option C</strong></td>
                                <td>Third answer choice</td>
                                <td>Kolkata</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Option D</strong></td>
                                <td>Fourth answer choice</td>
                                <td>Chennai</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Correct Answer</strong></td>
                                <td>A, B, C, or D</td>
                                <td>B</td>
                                <td><span class="badge bg-danger">Yes</span></td>
                            </tr>
                            <tr>
                                <td><strong>Subject</strong></td>
                                <td>Subject name</td>
                                <td>Geography</td>
                                <td><span class="badge bg-warning">Optional</span></td>
                            </tr>
                            <tr>
                                <td><strong>Class</strong></td>
                                <td>Class level</td>
                                <td>8</td>
                                <td><span class="badge bg-warning">Optional</span></td>
                            </tr>
                            <tr>
                                <td><strong>Difficulty</strong></td>
                                <td>easy, medium, or hard</td>
                                <td>medium</td>
                                <td><span class="badge bg-warning">Optional</span></td>
                            </tr>
                            <tr>
                                <td><strong>Marks</strong></td>
                                <td>Points (1-10)</td>
                                <td>2</td>
                                <td><span class="badge bg-warning">Optional</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload visual feedback
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'No file selected';
            const uploadArea = document.querySelector('.upload-area');
            uploadArea.innerHTML = `
                <i class="fas fa-file-excel fa-3x mb-3 text-success"></i>
                <h5>File Selected</h5>
                <p><strong>${fileName}</strong></p>
                <small>Click "Import Questions" to upload</small>
            `;
        });

        // Form submission feedback
        document.getElementById('importForm').addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Importing...';
            button.disabled = true;
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>