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

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Add new student
    if (isset($_POST['add_student'])) {
        $name = trim($_POST['student_name']);
        $roll = trim($_POST['roll_number']);
        $email = trim($_POST['email']);
        $class = $_POST['class'];
        $section = $_POST['section'];
        
        // Validate inputs
        if (empty($name) || empty($roll) || empty($class) || empty($section)) {
            $error = "Please fill in all required fields";
        } else {
            // Check if roll number already exists
            $check_stmt = $conn->prepare("SELECT id FROM students WHERE roll_number = ?");
            $check_stmt->bind_param("s", $roll);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = "Roll number already exists";
            } else {
                // Insert new student
                $stmt = $conn->prepare("INSERT INTO students (name, roll_number, email, class, section) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $roll, $email, $class, $section);
                
                if ($stmt->execute()) {
                    $message = "Student added successfully!";
                } else {
                    $error = "Error adding student: " . $stmt->error;
                }
                $stmt->close();
            }
            $check_stmt->close();
        }
    }
    
    // Add bulk students for a class
    if (isset($_POST['add_bulk_students'])) {
        $class = $_POST['bulk_class'];
        $section = $_POST['bulk_section'];
        $start_roll = (int)$_POST['start_roll_number'];
        $student_names = explode("\n", $_POST['student_names']);
        
        $added_count = 0;
        $errors = [];
        
        foreach ($student_names as $index => $name) {
            $name = trim($name);
            if (!empty($name)) {
                $roll_number = $class . 'CS' . str_pad($start_roll + $index, 3, '0', STR_PAD_LEFT);
                $email = strtolower(str_replace(' ', '.', $name)) . '@student.school.edu';
                
                $stmt = $conn->prepare("INSERT INTO students (name, roll_number, email, class, section) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $roll_number, $email, $class, $section);
                
                if ($stmt->execute()) {
                    $added_count++;
                } else {
                    $errors[] = "Failed to add: $name";
                }
                $stmt->close();
            }
        }
        
        if ($added_count > 0) {
            $message = "Successfully added $added_count students to Class $class Section $section";
        }
        if (!empty($errors)) {
            $error = implode(', ', $errors);
        }
    }
    
    // Generate roll numbers for a class
    if (isset($_POST['generate_rolls'])) {
        $class = $_POST['gen_class'];
        $section = $_POST['gen_section'];
        $prefix = $_POST['roll_prefix'];
        $start_num = (int)$_POST['start_number'];
        
        // Get students in this class/section without roll numbers or with temporary ones
        $students_query = "SELECT id, name FROM students WHERE class = ? AND section = ? ORDER BY name";
        $stmt = $conn->prepare($students_query);
        $stmt->bind_param("ss", $class, $section);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $updated_count = 0;
        $current_num = $start_num;
        
        while ($student = $result->fetch_assoc()) {
            $new_roll = $prefix . str_pad($current_num, 3, '0', STR_PAD_LEFT);
            
            $update_stmt = $conn->prepare("UPDATE students SET roll_number = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_roll, $student['id']);
            
            if ($update_stmt->execute()) {
                $updated_count++;
                $current_num++;
            }
            $update_stmt->close();
        }
        
        $stmt->close();
        $message = "Updated roll numbers for $updated_count students in Class $class Section $section";
    }
}

// Redirect back with message
if (!empty($message)) {
    header("Location: students_by_class.php?message=" . urlencode($message));
    exit();
}
if (!empty($error)) {
    header("Location: students_by_class.php?error=" . urlencode($error));
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .manage-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .manage-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        .form-section {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .form-control, .form-select, .form-control:focus, .form-select:focus {
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }
        .form-select option {
            background: #11998e;
            color: white;
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
    </style>
</head>
<body class="manage-container">
    <div class="container">
        <!-- Header -->
        <div class="manage-card">
            <div class="text-center mb-4">
                <i class="fas fa-user-cog" style="font-size: 4rem; color: var(--primary-color);"></i>
                <h2 class="mt-3 mb-2 text-gradient">Advanced Student Management</h2>
                <p class="text-muted">Add individual students, bulk import, and manage class records</p>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= htmlspecialchars($_GET['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Bulk Add Students -->
        <div class="form-section">
            <h4 class="mb-3">
                <i class="fas fa-users me-2"></i>Bulk Add Students
            </h4>
            <p class="mb-4">Add multiple students at once to a specific class and section</p>
            
            <form method="POST">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Class</label>
                        <select class="form-select" name="bulk_class" required>
                            <option value="">Select Class</option>
                            <option value="6">Class 6</option>
                            <option value="7">Class 7</option>
                            <option value="8">Class 8</option>
                            <option value="9">Class 9</option>
                            <option value="10">Class 10</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Section</label>
                        <select class="form-select" name="bulk_section" required>
                            <option value="">Section</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Starting Roll Number</label>
                        <input type="number" class="form-control" name="start_roll_number" value="1" min="1" required>
                        <small class="text-light">Will auto-generate: ClassCS001, ClassCS002, etc.</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Student Names (One per line)</label>
                    <textarea class="form-control" name="student_names" placeholder="Enter student names, one per line:&#10;John Doe&#10;Jane Smith&#10;Mike Johnson" required></textarea>
                </div>
                
                <button type="submit" name="add_bulk_students" class="btn btn-light">
                    <i class="fas fa-plus-circle me-2"></i>Add All Students
                </button>
            </form>
        </div>

        <!-- Generate Roll Numbers -->
        <div class="form-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h4 class="mb-3">
                <i class="fas fa-hashtag me-2"></i>Generate Roll Numbers
            </h4>
            <p class="mb-4">Generate sequential roll numbers for existing students in a class</p>
            
            <form method="POST">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">Class</label>
                        <select class="form-select" name="gen_class" required>
                            <option value="">Class</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Section</label>
                        <select class="form-select" name="gen_section" required>
                            <option value="">Sec</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Roll Number Prefix</label>
                        <input type="text" class="form-control" name="roll_prefix" placeholder="e.g., 8CS" value="8CS" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Start Number</label>
                        <input type="number" class="form-control" name="start_number" value="1" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" name="generate_rolls" class="btn btn-light w-100">
                            <i class="fas fa-magic me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Class Templates -->
        <div class="manage-card">
            <h4 class="mb-3">
                <i class="fas fa-clipboard-list me-2"></i>Quick Class Templates
            </h4>
            <p class="text-muted mb-4">Pre-defined student sets for quick class setup</p>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <i class="fas fa-seedling text-primary mb-2" style="font-size: 2rem;"></i>
                            <h5>Small Class</h5>
                            <p class="text-muted">15-20 students per section</p>
                            <button class="btn btn-primary btn-sm" onclick="applyTemplate('small')">
                                Apply Template
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <i class="fas fa-users text-success mb-2" style="font-size: 2rem;"></i>
                            <h5>Medium Class</h5>
                            <p class="text-muted">25-30 students per section</p>
                            <button class="btn btn-success btn-sm" onclick="applyTemplate('medium')">
                                Apply Template
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-warning">
                        <div class="card-body text-center">
                            <i class="fas fa-university text-warning mb-2" style="font-size: 2rem;"></i>
                            <h5>Large Class</h5>
                            <p class="text-muted">35-40 students per section</p>
                            <button class="btn btn-warning btn-sm" onclick="applyTemplate('large')">
                                Apply Template
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="manage-card">
            <h4 class="mb-3">
                <i class="fas fa-tools me-2"></i>Navigation
            </h4>
            <div class="row">
                <div class="col-md-3">
                    <a href="students_by_class.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-eye me-2"></i>View All Students
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="admin.php" class="btn btn-secondary w-100 mb-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="setup_database.php" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-database me-2"></i>Reset Database
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="index.php" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-home me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function applyTemplate(type) {
            const templates = {
                small: [
                    "Aarav Sharma", "Diya Patel", "Arjun Singh", "Anaya Gupta", "Vivaan Kumar",
                    "Isha Agarwal", "Reyansh Jain", "Myra Verma", "Kabir Mehta", "Saanvi Reddy",
                    "Atharv Mishra", "Kiara Nair", "Vihaan Sood", "Aadya Bansal", "Aryan Kapoor"
                ],
                medium: [
                    "Aarav Sharma", "Diya Patel", "Arjun Singh", "Anaya Gupta", "Vivaan Kumar",
                    "Isha Agarwal", "Reyansh Jain", "Myra Verma", "Kabir Mehta", "Saanvi Reddy",
                    "Atharv Mishra", "Kiara Nair", "Vihaan Sood", "Aadya Bansal", "Aryan Kapoor",
                    "Navya Choudhary", "Ishaan Saxena", "Riya Bhatt", "Ayaan Das", "Avni Malhotra",
                    "Aadhav Iyer", "Dhriti Tiwari", "Arnav Rao", "Anvi Pandey", "Veer Chandra"
                ],
                large: [
                    "Aarav Sharma", "Diya Patel", "Arjun Singh", "Anaya Gupta", "Vivaan Kumar",
                    "Isha Agarwal", "Reyansh Jain", "Myra Verma", "Kabir Mehta", "Saanvi Reddy",
                    "Atharv Mishra", "Kiara Nair", "Vihaan Sood", "Aadya Bansal", "Aryan Kapoor",
                    "Navya Choudhary", "Ishaan Saxena", "Riya Bhatt", "Ayaan Das", "Avni Malhotra",
                    "Aadhav Iyer", "Dhriti Tiwari", "Arnav Rao", "Anvi Pandey", "Veer Chandra",
                    "Aarna Desai", "Rudra Bhat", "Kavya Pillai", "Dev Agarwal", "Mira Joshi",
                    "Kian Sethi", "Tara Nair", "Rohan Gupta", "Naina Singh", "Arya Mehta",
                    "Zara Patel", "Yash Kumar", "Sia Verma", "Neil Sharma", "Riya Agarwal"
                ]
            };
            
            const textarea = document.querySelector('textarea[name="student_names"]');
            textarea.value = templates[type].join('\n');
            
            // Scroll to the form
            textarea.scrollIntoView({ behavior: 'smooth' });
            textarea.focus();
        }
        
        // Auto-update roll prefix based on class selection
        document.querySelector('select[name="gen_class"]').addEventListener('change', function() {
            const prefix = this.value + 'CS';
            document.querySelector('input[name="roll_prefix"]').value = prefix;
        });
    </script>
</body>
</html>