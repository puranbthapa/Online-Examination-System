<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students by Class - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .students-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .students-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        .class-header {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .class-6 { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #333; }
        .class-7 { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; }
        .class-8 { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #333; }
        .class-9 { background: linear-gradient(135deg, #a8caba 0%, #5d4e75 100%); }
        .class-10 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        
        .student-row {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .student-row:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .add-student-form {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .form-control, .form-select {
            border: 2px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }
        .form-control:focus, .form-select:focus {
            border-color: white;
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .form-select option {
            background: #667eea;
            color: white;
        }
        .stats-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        .filter-tabs {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .nav-pills .nav-link {
            border-radius: 20px;
            margin: 0 5px;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="students-container">
    <div class="container">
        <!-- Header -->
        <div class="students-card">
            <div class="text-center mb-4">
                <i class="fas fa-school" style="font-size: 4rem; color: var(--primary-color);"></i>
                <h2 class="mt-3 mb-2 text-gradient">Students Management by Class</h2>
                <p class="text-muted">Manage and view students organized by their classes</p>
            </div>
        </div>

        <!-- Statistics Row -->
        <div class="row">
            <?php
            // Database connection
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "online_exam_system";

            $conn = new mysqli($servername, $username, $password, $dbname);
            
            // Get class statistics
            $class_stats = [];
            if (!$conn->connect_error) {
                $result = $conn->query("SELECT class, COUNT(*) as count FROM students GROUP BY class ORDER BY class");
                while ($row = $result->fetch_assoc()) {
                    $class_stats[$row['class']] = $row['count'];
                }
            }
            
            foreach (['6', '7', '8', '9', '10'] as $class): 
                $count = isset($class_stats[$class]) ? $class_stats[$class] : 0;
            ?>
                <div class="col-md-2">
                    <div class="stats-card class-<?= $class ?>">
                        <i class="fas fa-users" style="font-size: 2rem;"></i>
                        <h4><?= $count ?></h4>
                        <p class="mb-0">Class <?= $class ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Add Student Form -->
        <div class="add-student-form">
            <h4 class="mb-3">
                <i class="fas fa-user-plus me-2"></i>Add New Student
            </h4>
            <form method="POST" action="manage_students.php">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="student_name" placeholder="Student Name" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" name="roll_number" placeholder="Roll Number" required>
                    </div>
                    <div class="col-md-3">
                        <input type="email" class="form-control" name="email" placeholder="Email Address">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="class" required>
                            <option value="">Select Class</option>
                            <option value="6">Class 6</option>
                            <option value="7">Class 7</option>
                            <option value="8">Class 8</option>
                            <option value="9">Class 9</option>
                            <option value="10">Class 10</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <select class="form-select" name="section" required>
                            <option value="">Sec</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" name="add_student" class="btn btn-light w-100">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Class Filter Tabs -->
        <div class="filter-tabs">
            <ul class="nav nav-pills justify-content-center" id="classFilter">
                <li class="nav-item">
                    <a class="nav-link active" href="#" data-class="all">All Classes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-class="6">Class 6</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-class="7">Class 7</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-class="8">Class 8</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-class="9">Class 9</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-class="10">Class 10</a>
                </li>
            </ul>
        </div>

        <!-- Students by Class -->
        <?php
        if (!$conn->connect_error) {
            $classes = ['6', '7', '8', '9', '10'];
            foreach ($classes as $class_num):
                $students_query = "SELECT * FROM students WHERE class = '$class_num' ORDER BY section, roll_number";
                $students_result = $conn->query($students_query);
                
                if ($students_result && $students_result->num_rows > 0):
        ?>
        <div class="students-card class-section" data-class="<?= $class_num ?>">
            <div class="class-header class-<?= $class_num ?>">
                <h3>
                    <i class="fas fa-graduation-cap me-2"></i>
                    Class <?= $class_num ?> Students
                    <span class="badge bg-light text-dark ms-2"><?= $students_result->num_rows ?> Students</span>
                </h3>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Name</th>
                            <th width="15%">Roll Number</th>
                            <th width="30%">Email</th>
                            <th width="10%">Section</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 1;
                        while ($student = $students_result->fetch_assoc()): 
                        ?>
                        <tr class="student-row" onclick="selectStudent('<?= htmlspecialchars($student['name']) ?>', '<?= htmlspecialchars($student['roll_number']) ?>')">
                            <td><?= $counter++ ?></td>
                            <td>
                                <i class="fas fa-user me-2 text-primary"></i>
                                <strong><?= htmlspecialchars($student['name']) ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= htmlspecialchars($student['roll_number']) ?></span>
                            </td>
                            <td>
                                <i class="fas fa-envelope me-2 text-muted"></i>
                                <?= htmlspecialchars($student['email']) ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary">Section <?= htmlspecialchars($student['section']) ?></span>
                            </td>
                            <td>
                                <a href="manage_student.php?student_id=<?= $student['id'] ?>" class="btn btn-sm btn-success me-1" title="Manage Student">
                                    <i class="fas fa-cogs"></i>
                                </a>
                                <button class="btn btn-sm btn-primary me-1" onclick="editStudent(<?= $student['id'] ?>)" title="Edit Student">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteStudent(<?= $student['id'] ?>)" title="Delete Student">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php 
                endif;
            endforeach;
        } else {
            echo '<div class="alert alert-danger">Database connection failed: ' . $conn->connect_error . '</div>';
        }
        
        $conn->close();
        ?>

        <!-- Quick Actions -->
        <div class="students-card">
            <h4 class="mb-3">
                <i class="fas fa-tools me-2"></i>Quick Actions
            </h4>
            <div class="row">
                <div class="col-md-3">
                    <a href="index.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-home me-2"></i>Back to Login
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="demo_students.php" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-users me-2"></i>Demo Students
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="admin.php" class="btn btn-secondary w-100 mb-2">
                        <i class="fas fa-user-shield me-2"></i>Admin Panel
                    </a>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-info w-100 mb-2" onclick="exportStudents()">
                        <i class="fas fa-download me-2"></i>Export Students
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Class filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterLinks = document.querySelectorAll('#classFilter .nav-link');
            const classSections = document.querySelectorAll('.class-section');
            
            filterLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    filterLinks.forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    const filterClass = this.getAttribute('data-class');
                    
                    classSections.forEach(section => {
                        if (filterClass === 'all' || section.getAttribute('data-class') === filterClass) {
                            section.style.display = 'block';
                            section.style.animation = 'fadeIn 0.5s ease';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                });
            });
        });
        
        // Select student for testing
        function selectStudent(name, rollNumber) {
            if (confirm('Use this student for exam testing?')) {
                // Create a form and submit to login
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'login.php';
                
                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'student_name';
                nameInput.value = name;
                form.appendChild(nameInput);
                
                const rollInput = document.createElement('input');
                rollInput.type = 'hidden';
                rollInput.name = 'roll_number';
                rollInput.value = rollNumber;
                form.appendChild(rollInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Edit student (placeholder)
        function editStudent(studentId) {
            alert('Edit functionality coming soon! Student ID: ' + studentId);
        }
        
        // Delete student (placeholder)
        function deleteStudent(studentId) {
            if (confirm('Are you sure you want to delete this student?')) {
                alert('Delete functionality coming soon! Student ID: ' + studentId);
            }
        }
        
        // Export students (placeholder)
        function exportStudents() {
            alert('Export functionality coming soon! This will generate a CSV file with all student data.');
        }
        
        // Add animations
        document.addEventListener('DOMContentLoaded', function() {
            const studentRows = document.querySelectorAll('.student-row');
            
            studentRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 50);
            });
        });
    </script>
</body>
</html>