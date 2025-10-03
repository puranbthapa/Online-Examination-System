<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Reference Guide - Online Exam System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .card { break-inside: avoid; }
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .quick-ref-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
            page-break-inside: avoid;
        }
        
        .card-header-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem;
        }
        
        .card-header-admin {
            background: linear-gradient(45deg, #dc3545, #6f42c1);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem;
        }
        
        .step-mini {
            background: #f8f9fa;
            border-left: 3px solid #667eea;
            padding: 0.5rem;
            margin: 0.5rem 0;
            border-radius: 0 5px 5px 0;
        }
        
        .demo-creds {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 5px;
            padding: 0.5rem;
            margin: 0.5rem 0;
        }
        
        .print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .qr-placeholder {
            width: 80px;
            height: 80px;
            background: #e9ecef;
            border: 2px dashed #adb5bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="text-center mb-4 no-print">
            <h1><i class="fas fa-bookmark me-2"></i>Quick Reference Guide</h1>
            <p class="text-muted">Printable reference cards for students and administrators</p>
        </div>
        
        <!-- Student Quick Reference -->
        <div class="row">
            <div class="col-md-6">
                <div class="quick-ref-card">
                    <div class="card-header-custom">
                        <h4 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Student Quick Reference</h4>
                    </div>
                    <div class="card-body">
                        <h6><i class="fas fa-sign-in-alt me-2 text-primary"></i>How to Login</h6>
                        <div class="step-mini">
                            <strong>1.</strong> Go to exam website<br>
                            <strong>2.</strong> Enter exact name & roll number<br>
                            <strong>3.</strong> Click "Login"
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-play-circle me-2 text-success"></i>Taking an Exam</h6>
                        <div class="step-mini">
                            <strong>1.</strong> Dashboard → Start Exam<br>
                            <strong>2.</strong> Select subject/exam<br>
                            <strong>3.</strong> Read instructions carefully<br>
                            <strong>4.</strong> Click "Start Exam" (timer starts!)<br>
                            <strong>5.</strong> Answer questions<br>
                            <strong>6.</strong> Submit before time expires
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-clock me-2 text-warning"></i>Important Tips</h6>
                        <ul class="small">
                            <li>Timer starts when you click "Start Exam"</li>
                            <li>Green = answered, Gray = not answered</li>
                            <li>Auto-submit when time expires</li>
                            <li>Submit 2-3 minutes early to be safe</li>
                        </ul>
                        
                        <h6 class="mt-3"><i class="fas fa-user-friends me-2 text-info"></i>Demo Accounts</h6>
                        <div class="demo-creds">
                            <small>
                                <strong>Class 6:</strong> Aarav Sharma / 001<br>
                                <strong>Class 8:</strong> Arjun Patel / 021<br>
                                <strong>Class 10:</strong> Aditya Singh / 041
                            </small>
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-question-circle me-2 text-danger"></i>Need Help?</h6>
                        <ul class="small">
                            <li>Check internet connection</li>
                            <li>Try refreshing page</li>
                            <li>Contact teacher immediately</li>
                            <li>Use demo accounts for practice</li>
                        </ul>
                        
                        <div class="text-center mt-3">
                            <div class="qr-placeholder mx-auto">
                                QR Code<br>to System
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Admin Quick Reference -->
            <div class="col-md-6">
                <div class="quick-ref-card">
                    <div class="card-header-admin">
                        <h4 class="mb-0"><i class="fas fa-user-shield me-2"></i>Admin Quick Reference</h4>
                    </div>
                    <div class="card-body">
                        <h6><i class="fas fa-cogs me-2 text-danger"></i>Create New Exam</h6>
                        <div class="step-mini">
                            <strong>1.</strong> Admin Panel → Manage Exams<br>
                            <strong>2.</strong> Click "Create New Exam"<br>
                            <strong>3.</strong> Fill exam details<br>
                            <strong>4.</strong> Set status to "Active"<br>
                            <strong>5.</strong> Save exam
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-users me-2 text-primary"></i>Student Management</h6>
                        <div class="step-mini">
                            <strong>View:</strong> students_by_class.php<br>
                            <strong>Demo:</strong> demo_students.php<br>
                            <strong>Add:</strong> Modify setup_database.php<br>
                            <strong>Classes:</strong> 6, 7, 8, 9, 10
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-database me-2 text-success"></i>System Setup</h6>
                        <div class="step-mini">
                            <strong>Initial:</strong> Run setup_database.php<br>
                            <strong>Config:</strong> Update config.php<br>
                            <strong>Samples:</strong> Run setup_sample_exams.php<br>
                            <strong>Reset:</strong> Use reset_questions.php
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-key me-2 text-warning"></i>Default Credentials</h6>
                        <div class="demo-creds">
                            <small>
                                <strong>Admin:</strong> admin / admin123<br>
                                <strong>Change in production!</strong>
                            </small>
                        </div>
                        
                        <h6 class="mt-3"><i class="fas fa-chart-bar me-2 text-info"></i>Current Question Bank</h6>
                        <ul class="small">
                            <li>Computer Science: 25 questions</li>
                            <li>Mathematics: 15 questions</li>
                            <li>Science: 15 questions</li>
                            <li>English: 10 questions</li>
                            <li>Social Studies: 5 questions</li>
                        </ul>
                        
                        <h6 class="mt-3"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Troubleshooting</h6>
                        <ul class="small">
                            <li>Database errors → Check config.php</li>
                            <li>Login issues → Verify student records</li>
                            <li>Timer problems → Check JavaScript</li>
                            <li>No questions → Run question setup</li>
                        </ul>
                        
                        <div class="text-center mt-3">
                            <div class="qr-placeholder mx-auto">
                                QR Code<br>to Admin
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Overview -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="quick-ref-card">
                    <div class="card-header-custom">
                        <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>System Overview</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <h6><i class="fas fa-file-code me-2 text-primary"></i>Key Files</h6>
                                <ul class="small">
                                    <li><code>index.php</code> - Student login</li>
                                    <li><code>dashboard.php</code> - Student dashboard</li>
                                    <li><code>exam.php</code> - Exam interface</li>
                                    <li><code>admin.php</code> - Admin panel</li>
                                    <li><code>manage_exams.php</code> - Exam management</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6><i class="fas fa-database me-2 text-success"></i>Database Tables</h6>
                                <ul class="small">
                                    <li><code>students</code> - Student accounts</li>
                                    <li><code>questions</code> - Question bank</li>
                                    <li><code>exams</code> - Exam configurations</li>
                                    <li><code>results</code> - Exam results</li>
                                    <li><code>admin</code> - Admin accounts</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6><i class="fas fa-tools me-2 text-warning"></i>Utility Scripts</h6>
                                <ul class="small">
                                    <li><code>setup_database.php</code> - Initialize system</li>
                                    <li><code>reset_questions.php</code> - Clear questions</li>
                                    <li><code>setup_sample_exams.php</code> - Add samples</li>
                                    <li><code>config.php</code> - Database config</li>
                                </ul>
                            </div>
                            <div class="col-md-3">
                                <h6><i class="fas fa-book me-2 text-info"></i>Documentation</h6>
                                <ul class="small">
                                    <li><code>student_manual.php</code> - Student guide</li>
                                    <li><code>admin_manual.php</code> - Admin guide</li>
                                    <li><code>quick_reference.php</code> - This guide</li>
                                    <li>Demo accounts available</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6><i class="fas fa-graduation-cap me-2 text-primary"></i>Student Flow</h6>
                                <div class="small">
                                    Login → Dashboard → Select Subject → Instructions → Exam → Results
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-user-shield me-2 text-danger"></i>Admin Flow</h6>
                                <div class="small">
                                    Admin Panel → Manage Exams → Create/Edit → Student Management
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-4 no-print">
            <p class="text-muted small">
                Online Exam System - Complete examination management solution<br>
                <a href="index.php">Student Portal</a> | 
                <a href="admin.php">Admin Panel</a> | 
                <a href="student_manual.php">Student Manual</a> | 
                <a href="admin_manual.php">Admin Manual</a>
            </p>
        </div>
    </div>
    
    <!-- Print Button -->
    <button class="btn btn-primary print-btn no-print" onclick="window.print()">
        <i class="fas fa-print me-2"></i>Print Reference
    </button>
    
    <script>
        // Auto-focus on print-friendly version
        document.addEventListener('DOMContentLoaded', function() {
            // Add any additional JavaScript for interactive elements
        });
    </script>
</body>
</html>