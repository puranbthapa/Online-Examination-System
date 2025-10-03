<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin User Manual - Online Exam System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #dc3545 0%, #6f42c1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .manual-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            margin: 2rem auto;
            max-width: 1200px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(45deg, #dc3545, #6f42c1);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .content {
            padding: 2rem;
        }

        .section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #dc3545;
        }

        .step {
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }

        .step-number {
            background: #dc3545;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 1rem;
        }

        .screenshot-placeholder {
            background: #e9ecef;
            border: 2px dashed #adb5bd;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            color: #6c757d;
            margin: 1rem 0;
        }

        .nav-pills .nav-link {
            color: #dc3545;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            margin: 0 0.25rem;
        }

        .nav-pills .nav-link.active {
            background: #dc3545;
        }

        .alert-admin {
            background: linear-gradient(45deg, #dc3545, #6f42c1);
            color: white;
            border: none;
        }

        .alert-warning-admin {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            color: white;
            border: none;
        }

        .btn-admin {
            background: linear-gradient(45deg, #dc3545, #6f42c1);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            color: white;
        }

        .table th {
            background: #dc3545;
            color: white;
            border: none;
        }

        .feature-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
            border-left: 4px solid #dc3545;
        }

        .toc {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .toc a {
            color: #dc3545;
            text-decoration: none;
            display: block;
            padding: 0.25rem 0;
        }

        .toc a:hover {
            color: #6f42c1;
            text-decoration: underline;
        }

        .code-block {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 1rem;
            font-family: 'Courier New', monospace;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="manual-container">
            <div class="header">
                <h1><i class="fas fa-user-shield me-3"></i>Administrator User Manual</h1>
                <p class="mb-0">Complete Guide to Managing the Online Exam System</p>
            </div>

            <div class="content">
                <!-- Navigation Tabs -->
                <ul class="nav nav-pills justify-content-center mb-4" id="admin-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="pill" data-bs-target="#overview" type="button" role="tab">
                            <i class="fas fa-info-circle me-2"></i>Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="setup-tab" data-bs-toggle="pill" data-bs-target="#setup" type="button" role="tab">
                            <i class="fas fa-cog me-2"></i>System Setup
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="exams-tab" data-bs-toggle="pill" data-bs-target="#exams" type="button" role="tab">
                            <i class="fas fa-clipboard-list me-2"></i>Exam Management
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="students-tab" data-bs-toggle="pill" data-bs-target="#students" type="button" role="tab">
                            <i class="fas fa-users me-2"></i>Student Management
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="maintenance-tab" data-bs-toggle="pill" data-bs-target="#maintenance" type="button" role="tab">
                            <i class="fas fa-tools me-2"></i>Maintenance
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="admin-content">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-info-circle me-2"></i>Administrator Overview</h3>
                            
                            <div class="toc">
                                <h5>Administrative Functions</h5>
                                <a href="#admin-features">1. Key Administrative Features</a>
                                <a href="#system-architecture">2. System Architecture</a>
                                <a href="#user-roles">3. User Roles & Permissions</a>
                                <a href="#quick-start">4. Quick Start Guide</a>
                            </div>

                            <div id="admin-features">
                                <h4>1. Key Administrative Features</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <h5><i class="fas fa-cogs text-danger me-2"></i>Exam Management</h5>
                                            <ul>
                                                <li>Create and configure exams</li>
                                                <li>Set timing and question parameters</li>
                                                <li>Schedule exam availability</li>
                                                <li>Monitor exam status</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <h5><i class="fas fa-users text-primary me-2"></i>Student Management</h5>
                                            <ul>
                                                <li>Add/remove student accounts</li>
                                                <li>Organize students by class</li>
                                                <li>View student performance</li>
                                                <li>Export student data</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <h5><i class="fas fa-question-circle text-success me-2"></i>Question Bank</h5>
                                            <ul>
                                                <li>Multi-subject question database</li>
                                                <li>Difficulty level classification</li>
                                                <li>Class-specific content</li>
                                                <li>Easy bulk import/export</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="feature-card">
                                            <h5><i class="fas fa-chart-bar text-warning me-2"></i>Analytics & Reports</h5>
                                            <ul>
                                                <li>Real-time exam monitoring</li>
                                                <li>Performance analytics</li>
                                                <li>Result summaries</li>
                                                <li>Export capabilities</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="system-architecture">
                                <h4>2. System Architecture</h4>
                                <div class="alert alert-admin">
                                    <h5><i class="fas fa-server me-2"></i>Technical Stack</h5>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Frontend:</strong><br>
                                            HTML5, CSS3, Bootstrap 5, JavaScript
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Backend:</strong><br>
                                            PHP 7.4+, MySQL 5.7+
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Server:</strong><br>
                                            Apache/Nginx, XAMPP/WAMP
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Security:</strong><br>
                                            Session management, SQL injection protection
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="user-roles">
                                <h4>3. User Roles & Permissions</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Role</th>
                                                <th>Permissions</th>
                                                <th>Access Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Super Admin</strong></td>
                                                <td>Full system access, user management, system configuration</td>
                                                <td>Complete</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Exam Administrator</strong></td>
                                                <td>Exam creation, question management, result viewing</td>
                                                <td>Exam Operations</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Teacher</strong></td>
                                                <td>Subject-specific exam management, student results</td>
                                                <td>Limited</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Student</strong></td>
                                                <td>Take exams, view own results</td>
                                                <td>Exam Taking Only</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div id="quick-start">
                                <h4>4. Quick Start Guide</h4>
                                <div class="alert alert-warning-admin">
                                    <h5><i class="fas fa-rocket me-2"></i>Get Started in 5 Minutes</h5>
                                    <ol>
                                        <li><strong>Setup Database:</strong> Run setup_database.php</li>
                                        <li><strong>Add Students:</strong> Import or manually add student accounts</li>
                                        <li><strong>Create Exam:</strong> Use Manage Exams to create your first exam</li>
                                        <li><strong>Test System:</strong> Use demo accounts to test functionality</li>
                                        <li><strong>Go Live:</strong> Provide students with login credentials</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Setup Tab -->
                    <div class="tab-pane fade" id="setup" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-cog me-2"></i>System Setup</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Initial Database Setup</h5>
                                        <p>Run the database setup script to initialize the system:</p>
                                        <div class="code-block">
                                            Navigate to: http://yourserver/onlineExamSystem/setup_database.php
                                        </div>
                                        <p>This will create:</p>
                                        <ul>
                                            <li>Students table with demo accounts</li>
                                            <li>Questions table with sample questions</li>
                                            <li>Exams table for exam management</li>
                                            <li>Results table for storing exam results</li>
                                            <li>Admin table for administrator accounts</li>
                                        </ul>
                                        <div class="alert alert-admin">
                                            <i class="fas fa-key me-2"></i>
                                            <strong>Default Admin Credentials:</strong><br>
                                            Username: admin<br>
                                            Password: admin123
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Configuration Settings</h5>
                                        <p>Modify the config.php file for your environment:</p>
                                        <div class="code-block">
$servername = "localhost";  // Your database server<br>
$username = "root";         // Database username<br>
$password = "";             // Database password<br>
$dbname = "online_exam_system"; // Database name
                                        </div>
                                        <div class="alert alert-warning-admin">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Security Note:</strong> Change default passwords and use strong credentials in production!
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Server Requirements</h5>
                                        <p>Ensure your server meets these requirements:</p>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Component</th>
                                                        <th>Minimum</th>
                                                        <th>Recommended</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>PHP Version</td>
                                                        <td>7.4</td>
                                                        <td>8.0+</td>
                                                    </tr>
                                                    <tr>
                                                        <td>MySQL Version</td>
                                                        <td>5.7</td>
                                                        <td>8.0+</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Web Server</td>
                                                        <td>Apache 2.4</td>
                                                        <td>Apache 2.4+ or Nginx</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Memory</td>
                                                        <td>256MB</td>
                                                        <td>512MB+</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Security Configuration</h5>
                                        <p>Implement these security measures:</p>
                                        <ul>
                                            <li><strong>File Permissions:</strong> Set appropriate file permissions (755 for directories, 644 for files)</li>
                                            <li><strong>SSL Certificate:</strong> Use HTTPS for production environments</li>
                                            <li><strong>Database Security:</strong> Create dedicated database user with limited privileges</li>
                                            <li><strong>Session Security:</strong> Configure secure session settings in PHP</li>
                                        </ul>
                                        <div class="code-block">
# Recommended .htaccess settings<br>
Options -Indexes<br>
RewriteEngine On<br>
# Force HTTPS<br>
RewriteCond %{HTTPS} off<br>
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Exam Management Tab -->
                    <div class="tab-pane fade" id="exams" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-clipboard-list me-2"></i>Exam Management</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Access Exam Management</h5>
                                        <p>Navigate to the exam management interface:</p>
                                        <ul>
                                            <li>Go to Admin Panel → Manage Exams</li>
                                            <li>Or directly access: manage_exams.php</li>
                                        </ul>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-cogs fa-3x"></i>
                                            <p>Screenshot: Exam management dashboard</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Create New Exam</h5>
                                        <p>Click "Create New Exam" and fill in the exam details:</p>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Field</th>
                                                        <th>Description</th>
                                                        <th>Example</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Exam Title</td>
                                                        <td>Descriptive name for the exam</td>
                                                        <td>"Class 8 Mathematics Mid-term"</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Subject</td>
                                                        <td>Select from available subjects</td>
                                                        <td>Mathematics, Science, English</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Class</td>
                                                        <td>Target class level</td>
                                                        <td>6, 7, 8, 9, 10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Duration</td>
                                                        <td>Time limit in minutes</td>
                                                        <td>30 minutes</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Questions</td>
                                                        <td>Number of questions</td>
                                                        <td>10 questions</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Start Date</td>
                                                        <td>When exam becomes available</td>
                                                        <td>2025-10-15 09:00</td>
                                                    </tr>
                                                    <tr>
                                                        <td>End Date</td>
                                                        <td>When exam expires</td>
                                                        <td>2025-10-20 18:00</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Configure Exam Settings</h5>
                                        <p>Set additional exam parameters:</p>
                                        <ul>
                                            <li><strong>Status:</strong>
                                                <ul>
                                                    <li><span class="badge bg-success">Active</span> - Students can take the exam</li>
                                                    <li><span class="badge bg-secondary">Inactive</span> - Exam is disabled</li>
                                                    <li><span class="badge bg-primary">Scheduled</span> - Will become active automatically</li>
                                                </ul>
                                            </li>
                                            <li><strong>Instructions:</strong> Custom instructions for students</li>
                                        </ul>
                                        <div class="alert alert-admin">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Note:</strong> The system will automatically select random questions based on subject and class level.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Manage Existing Exams</h5>
                                        <p>From the exam management dashboard you can:</p>
                                        <ul>
                                            <li><strong>Edit:</strong> Modify exam parameters (title, timing, questions)</li>
                                            <li><strong>Delete:</strong> Remove exams (with confirmation)</li>
                                            <li><strong>Monitor:</strong> View exam status and student participation</li>
                                        </ul>
                                        <div class="alert alert-warning-admin">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Warning:</strong> Editing active exams may affect students currently taking them!
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Student Management Tab -->
                    <div class="tab-pane fade" id="students" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-users me-2"></i>Student Management</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>View Students by Class</h5>
                                        <p>Access student management through:</p>
                                        <ul>
                                            <li>Admin Panel → Manage Students</li>
                                            <li>Or directly: students_by_class.php</li>
                                        </ul>
                                        <p>Features available:</p>
                                        <ul>
                                            <li>View all students organized by class</li>
                                            <li>See student details (name, roll number, class)</li>
                                            <li>Quick access to demo students</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Add New Students</h5>
                                        <p>To add students to the system:</p>
                                        <div class="alert alert-admin">
                                            <h6><i class="fas fa-database me-2"></i>Database Method (Recommended for bulk)</h6>
                                            <p>Modify the setup_database.php file to add students in bulk:</p>
                                            <div class="code-block">
// Add to the $students array<br>
[<br>
&nbsp;&nbsp;'name' => 'Student Name',<br>
&nbsp;&nbsp;'roll_number' => '001',<br>
&nbsp;&nbsp;'class' => '8'<br>
]
                                            </div>
                                        </div>
                                        <div class="alert alert-warning-admin">
                                            <h6><i class="fas fa-edit me-2"></i>Manual Method</h6>
                                            <p>For individual students, you can directly insert into the database:</p>
                                            <div class="code-block">
INSERT INTO students (name, roll_number, class)<br>
VALUES ('Student Name', '001', '8');
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Demo Students</h5>
                                        <p>The system includes 44 demo students across classes 6-10:</p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Available Classes:</h6>
                                                <ul>
                                                    <li>Class 6: 8 students</li>
                                                    <li>Class 7: 9 students</li>
                                                    <li>Class 8: 9 students</li>
                                                    <li>Class 9: 9 students</li>
                                                    <li>Class 10: 9 students</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Access Demo Students:</h6>
                                                <ul>
                                                    <li>demo_students.php - Full list</li>
                                                    <li>students_by_class.php - Organized view</li>
                                                    <li>Use for testing and training</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Student Performance Monitoring</h5>
                                        <p>Monitor student performance through:</p>
                                        <ul>
                                            <li><strong>Individual Results:</strong> Track each student's exam performance</li>
                                            <li><strong>Class Analytics:</strong> Compare performance across classes</li>
                                            <li><strong>Subject Analysis:</strong> Identify strengths and weaknesses by subject</li>
                                        </ul>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Performance Level</th>
                                                        <th>Score Range</th>
                                                        <th>Action Required</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><span class="badge bg-success">Excellent</span></td>
                                                        <td>80% - 100%</td>
                                                        <td>Continue current approach</td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="badge bg-warning">Good</span></td>
                                                        <td>60% - 79%</td>
                                                        <td>Minor improvements needed</td>
                                                    </tr>
                                                    <tr>
                                                        <td><span class="badge bg-danger">Needs Improvement</span></td>
                                                        <td>Below 60%</td>
                                                        <td>Additional support required</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance Tab -->
                    <div class="tab-pane fade" id="maintenance" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-tools me-2"></i>System Maintenance</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Database Maintenance</h5>
                                        <p>Regular database maintenance tasks:</p>
                                        <ul>
                                            <li><strong>Backup:</strong> Regular database backups (recommended daily)</li>
                                            <li><strong>Cleanup:</strong> Remove old exam sessions and temporary data</li>
                                            <li><strong>Optimization:</strong> Run database optimization queries</li>
                                        </ul>
                                        <div class="code-block">
# Backup command example<br>
mysqldump -u username -p online_exam_system > backup_$(date +%Y%m%d).sql<br><br>
# Cleanup old sessions<br>
DELETE FROM exam_sessions WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Question Bank Management</h5>
                                        <p>Maintain and expand your question database:</p>
                                        <ul>
                                            <li><strong>Add Questions:</strong> Expand question bank for different subjects/classes</li>
                                            <li><strong>Review Quality:</strong> Regularly review and update question content</li>
                                            <li><strong>Difficulty Balance:</strong> Ensure proper mix of easy/medium/hard questions</li>
                                        </ul>
                                        <div class="alert alert-admin">
                                            <i class="fas fa-lightbulb me-2"></i>
                                            <strong>Current Question Bank:</strong><br>
                                            • Computer Science: 25 questions (Classes 6-10)<br>
                                            • Mathematics: 15 questions (Classes 6-8)<br>
                                            • Science: 15 questions (Classes 6-8)<br>
                                            • English: 10 questions (Classes 6-7)<br>
                                            • Social Studies: 5 questions (Class 6)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>System Monitoring</h5>
                                        <p>Monitor system health and performance:</p>
                                        <ul>
                                            <li><strong>Server Resources:</strong> Monitor CPU, memory, and disk usage</li>
                                            <li><strong>Database Performance:</strong> Check query execution times</li>
                                            <li><strong>User Activity:</strong> Monitor concurrent user sessions</li>
                                            <li><strong>Error Logs:</strong> Regularly check PHP and server error logs</li>
                                        </ul>
                                        <div class="code-block">
# Check PHP error log<br>
tail -f /var/log/php_errors.log<br><br>
# Monitor database connections<br>
SHOW PROCESSLIST;
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Security Updates</h5>
                                        <p>Maintain system security:</p>
                                        <ul>
                                            <li><strong>Software Updates:</strong> Keep PHP, MySQL, and web server updated</li>
                                            <li><strong>Password Policy:</strong> Enforce strong passwords for admin accounts</li>
                                            <li><strong>Access Logs:</strong> Monitor login attempts and access patterns</li>
                                            <li><strong>SSL Certificates:</strong> Keep SSL certificates current</li>
                                        </ul>
                                        <div class="alert alert-warning-admin">
                                            <i class="fas fa-shield-alt me-2"></i>
                                            <strong>Security Checklist:</strong><br>
                                            ✓ Change default admin password<br>
                                            ✓ Enable HTTPS<br>
                                            ✓ Set proper file permissions<br>
                                            ✓ Disable directory browsing<br>
                                            ✓ Regular security updates
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">5</div>
                                    <div class="flex-grow-1">
                                        <h5>Troubleshooting Common Issues</h5>
                                        <div class="accordion" id="troubleshootingAccordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#issue1">
                                                        Database Connection Errors
                                                    </button>
                                                </h2>
                                                <div id="issue1" class="accordion-collapse collapse show" data-bs-parent="#troubleshootingAccordion">
                                                    <div class="accordion-body">
                                                        <strong>Symptoms:</strong> "Connection failed" errors<br>
                                                        <strong>Solutions:</strong>
                                                        <ul>
                                                            <li>Check database server status</li>
                                                            <li>Verify credentials in config.php</li>
                                                            <li>Ensure database exists</li>
                                                            <li>Check network connectivity</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue2">
                                                        Students Cannot Login
                                                    </button>
                                                </h2>
                                                <div id="issue2" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                                    <div class="accordion-body">
                                                        <strong>Symptoms:</strong> Login failures with correct credentials<br>
                                                        <strong>Solutions:</strong>
                                                        <ul>
                                                            <li>Verify student records in database</li>
                                                            <li>Check for case sensitivity issues</li>
                                                            <li>Ensure session handling is working</li>
                                                            <li>Clear browser cache and cookies</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue3">
                                                        Exam Timer Issues
                                                    </button>
                                                </h2>
                                                <div id="issue3" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                                    <div class="accordion-body">
                                                        <strong>Symptoms:</strong> Timer not working or incorrect display<br>
                                                        <strong>Solutions:</strong>
                                                        <ul>
                                                            <li>Ensure JavaScript is enabled</li>
                                                            <li>Check browser compatibility</li>
                                                            <li>Verify server time settings</li>
                                                            <li>Test with different browsers</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4 pt-4 border-top">
                    <a href="admin.php" class="btn btn-admin me-2">
                        <i class="fas fa-user-shield me-2"></i>Admin Panel
                    </a>
                    <a href="student_manual.php" class="btn btn-admin me-2">
                        <i class="fas fa-graduation-cap me-2"></i>Student Manual
                    </a>
                    <a href="index.php" class="btn btn-admin">
                        <i class="fas fa-home me-2"></i>Main Portal
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>