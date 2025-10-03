<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student User Manual - Online Exam System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            max-width: 1000px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(45deg, #667eea, #764ba2);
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
            border-left: 4px solid #667eea;
        }

        .step {
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }

        .step-number {
            background: #667eea;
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
            color: #667eea;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            margin: 0 0.25rem;
        }

        .nav-pills .nav-link.active {
            background: #667eea;
        }

        .alert-tip {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
        }

        .alert-warning-custom {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            color: white;
            border: none;
        }

        .btn-manual {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-manual:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            color: white;
        }

        .table th {
            background: #667eea;
            color: white;
            border: none;
        }

        .demo-credentials {
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .toc {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .toc a {
            color: #667eea;
            text-decoration: none;
            display: block;
            padding: 0.25rem 0;
        }

        .toc a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="manual-container">
            <div class="header">
                <h1><i class="fas fa-graduation-cap me-3"></i>Student User Manual</h1>
                <p class="mb-0">Complete Guide to Using the Online Exam System</p>
            </div>

            <div class="content">
                <!-- Navigation Tabs -->
                <ul class="nav nav-pills justify-content-center mb-4" id="manual-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="pill" data-bs-target="#overview" type="button" role="tab">
                            <i class="fas fa-info-circle me-2"></i>Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Process
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="exam-tab" data-bs-toggle="pill" data-bs-target="#exam" type="button" role="tab">
                            <i class="fas fa-clipboard-list me-2"></i>Taking Exams
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="results-tab" data-bs-toggle="pill" data-bs-target="#results" type="button" role="tab">
                            <i class="fas fa-chart-line me-2"></i>Viewing Results
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="troubleshooting-tab" data-bs-toggle="pill" data-bs-target="#troubleshooting" type="button" role="tab">
                            <i class="fas fa-tools me-2"></i>Troubleshooting
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="manual-content">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-info-circle me-2"></i>System Overview</h3>
                            
                            <div class="toc">
                                <h5>Table of Contents</h5>
                                <a href="#what-is-system">1. What is the Online Exam System?</a>
                                <a href="#system-requirements">2. System Requirements</a>
                                <a href="#key-features">3. Key Features</a>
                                <a href="#demo-accounts">4. Demo Student Accounts</a>
                            </div>

                            <div id="what-is-system">
                                <h4>1. What is the Online Exam System?</h4>
                                <p>The Online Exam System is a comprehensive web-based platform designed to conduct secure, timed examinations for students. It supports multiple subjects across different class levels with an intuitive interface.</p>
                                
                                <div class="alert alert-tip">
                                    <i class="fas fa-lightbulb me-2"></i>
                                    <strong>Tip:</strong> This system is designed to be user-friendly. If you can browse the internet, you can use this exam system!
                                </div>
                            </div>

                            <div id="system-requirements">
                                <h4>2. System Requirements</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Minimum Requirements:</h5>
                                        <ul>
                                            <li>Modern web browser (Chrome, Firefox, Safari, Edge)</li>
                                            <li>Stable internet connection</li>
                                            <li>JavaScript enabled</li>
                                            <li>Screen resolution: 1024x768 or higher</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Recommended:</h5>
                                        <ul>
                                            <li>Google Chrome (latest version)</li>
                                            <li>High-speed internet connection</li>
                                            <li>Desktop or laptop computer</li>
                                            <li>Quiet environment for concentration</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div id="key-features">
                                <h4>3. Key Features</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <i class="fas fa-clock text-primary" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Timed Exams</h5>
                                            <p>Automatic timer with visual countdown</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <i class="fas fa-mobile-alt text-success" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Responsive Design</h5>
                                            <p>Works on desktop, tablet, and mobile</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <i class="fas fa-chart-bar text-warning" style="font-size: 2rem;"></i>
                                            <h5 class="mt-2">Instant Results</h5>
                                            <p>Immediate feedback after submission</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="demo-accounts">
                                <h4>4. Demo Student Accounts</h4>
                                <p>Use these demo accounts to practice using the system:</p>
                                
                                <div class="demo-credentials">
                                    <h5><i class="fas fa-user-graduate me-2"></i>Sample Login Credentials</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Class 6 Student:</strong><br>
                                            Name: Aarav Sharma<br>
                                            Roll: 001
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Class 8 Student:</strong><br>
                                            Name: Arjun Patel<br>
                                            Roll: 021
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Class 10 Student:</strong><br>
                                            Name: Aditya Singh<br>
                                            Roll: 041
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Login Process Tab -->
                    <div class="tab-pane fade" id="login" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-sign-in-alt me-2"></i>Login Process</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Access the System</h5>
                                        <p>Open your web browser and navigate to the exam system URL provided by your teacher.</p>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-globe fa-3x"></i>
                                            <p>Screenshot: Login page with school branding</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Enter Your Credentials</h5>
                                        <p>Fill in your student name and roll number exactly as registered with your school.</p>
                                        <ul>
                                            <li><strong>Student Name:</strong> Enter your full name as it appears in school records</li>
                                            <li><strong>Roll Number:</strong> Enter your official roll number</li>
                                        </ul>
                                        <div class="alert alert-warning-custom">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Important:</strong> Credentials are case-sensitive. Make sure to enter them exactly as provided.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Click Login</h5>
                                        <p>After entering your credentials, click the "Login" button to access your dashboard.</p>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-mouse-pointer fa-3x"></i>
                                            <p>Screenshot: Login button highlighted</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Access Dashboard</h5>
                                        <p>Upon successful login, you'll be redirected to your student dashboard where you can:</p>
                                        <ul>
                                            <li>Start new exams</li>
                                            <li>View your results</li>
                                            <li>See available exam schedules</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Taking Exams Tab -->
                    <div class="tab-pane fade" id="exam" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-clipboard-list me-2"></i>Taking Exams</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Select Subject/Exam</h5>
                                        <p>From your dashboard, click "Start Exam" to see available exams for your class.</p>
                                        <ul>
                                            <li>Each exam card shows subject, duration, and question count</li>
                                            <li>Only active exams within the scheduled time are displayed</li>
                                            <li>Click on any exam card to proceed</li>
                                        </ul>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-list fa-3x"></i>
                                            <p>Screenshot: Subject selection page with exam cards</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Read Instructions</h5>
                                        <p>Carefully read all exam instructions before starting:</p>
                                        <ul>
                                            <li><strong>Time Limit:</strong> Note the total time allowed</li>
                                            <li><strong>Question Count:</strong> Number of questions to answer</li>
                                            <li><strong>Rules:</strong> Any specific exam rules</li>
                                            <li><strong>Submission:</strong> How to submit your answers</li>
                                        </ul>
                                        <div class="alert alert-tip">
                                            <i class="fas fa-clock me-2"></i>
                                            <strong>Time Management:</strong> Once you start, the timer begins immediately!
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Start the Exam</h5>
                                        <p>Click "Start Exam" button when you're ready to begin.</p>
                                        <div class="alert alert-warning-custom">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Warning:</strong> The timer starts immediately when you click "Start Exam"!
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">4</div>
                                    <div class="flex-grow-1">
                                        <h5>Answer Questions</h5>
                                        <p>Navigate through questions and select your answers:</p>
                                        <ul>
                                            <li><strong>Navigation:</strong> Use Previous/Next buttons or question numbers</li>
                                            <li><strong>Selection:</strong> Click on option A, B, C, or D</li>
                                            <li><strong>Review:</strong> You can change answers before submitting</li>
                                            <li><strong>Progress:</strong> Green = answered, Gray = not answered</li>
                                        </ul>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-question-circle fa-3x"></i>
                                            <p>Screenshot: Exam interface with question, options, and navigation</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">5</div>
                                    <div class="flex-grow-1">
                                        <h5>Monitor Time</h5>
                                        <p>Keep track of remaining time using the timer display:</p>
                                        <ul>
                                            <li><strong>Green:</strong> Plenty of time remaining</li>
                                            <li><strong>Yellow:</strong> Halfway through allocated time</li>
                                            <li><strong>Red:</strong> Less than 5 minutes remaining</li>
                                        </ul>
                                        <div class="alert alert-warning-custom">
                                            <i class="fas fa-hourglass-half me-2"></i>
                                            <strong>Auto-Submit:</strong> Exam will auto-submit when time expires!
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">6</div>
                                    <div class="flex-grow-1">
                                        <h5>Submit Exam</h5>
                                        <p>When finished or time is running out:</p>
                                        <ul>
                                            <li>Click "Submit Exam" button</li>
                                            <li>Confirm your submission in the popup dialog</li>
                                            <li>Wait for successful submission message</li>
                                        </ul>
                                        <div class="alert alert-tip">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Tip:</strong> Submit with a few minutes remaining to avoid auto-submission!
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Results Tab -->
                    <div class="tab-pane fade" id="results" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-chart-line me-2"></i>Viewing Results</h3>
                            
                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div class="flex-grow-1">
                                        <h5>Immediate Results</h5>
                                        <p>After submitting your exam, you'll see immediate results including:</p>
                                        <ul>
                                            <li><strong>Score:</strong> Number of correct answers</li>
                                            <li><strong>Percentage:</strong> Your score as a percentage</li>
                                            <li><strong>Grade:</strong> Letter grade or performance level</li>
                                            <li><strong>Time Taken:</strong> How long you took to complete</li>
                                        </ul>
                                        <div class="screenshot-placeholder">
                                            <i class="fas fa-trophy fa-3x"></i>
                                            <p>Screenshot: Results page showing score and performance</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div class="flex-grow-1">
                                        <h5>Access Results History</h5>
                                        <p>From your dashboard, click "View Results" to see all your past exam results:</p>
                                        <ul>
                                            <li>Results are organized by date and subject</li>
                                            <li>Each result shows performance indicators</li>
                                            <li>Color-coded performance levels (Excellent, Good, Needs Improvement)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="step">
                                <div class="d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div class="flex-grow-1">
                                        <h5>Understanding Performance Indicators</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Score Range</th>
                                                        <th>Performance Level</th>
                                                        <th>Color</th>
                                                        <th>Meaning</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>80% - 100%</td>
                                                        <td>Excellent</td>
                                                        <td><span class="badge bg-success">Green</span></td>
                                                        <td>Outstanding performance</td>
                                                    </tr>
                                                    <tr>
                                                        <td>60% - 79%</td>
                                                        <td>Good</td>
                                                        <td><span class="badge bg-warning">Orange</span></td>
                                                        <td>Good understanding</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Below 60%</td>
                                                        <td>Needs Improvement</td>
                                                        <td><span class="badge bg-danger">Red</span></td>
                                                        <td>Additional study required</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Troubleshooting Tab -->
                    <div class="tab-pane fade" id="troubleshooting" role="tabpanel">
                        <div class="section">
                            <h3><i class="fas fa-tools me-2"></i>Troubleshooting</h3>
                            
                            <div class="accordion" id="troubleshootingAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                            <i class="fas fa-sign-in-alt me-2"></i>Login Issues
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <h5>Problem: Cannot login with credentials</h5>
                                            <p><strong>Solutions:</strong></p>
                                            <ul>
                                                <li>Check that your name and roll number are entered exactly as registered</li>
                                                <li>Ensure there are no extra spaces before or after your entries</li>
                                                <li>Verify with your teacher that your account has been created</li>
                                                <li>Try using the demo accounts for testing</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                            <i class="fas fa-clock me-2"></i>Timer Issues
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <h5>Problem: Timer not working or showing incorrect time</h5>
                                            <p><strong>Solutions:</strong></p>
                                            <ul>
                                                <li>Refresh the page (you may lose progress)</li>
                                                <li>Check that JavaScript is enabled in your browser</li>
                                                <li>Ensure your system clock is correct</li>
                                                <li>Contact your teacher if the issue persists</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                            <i class="fas fa-wifi me-2"></i>Connection Issues
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <h5>Problem: Internet connection problems during exam</h5>
                                            <p><strong>Solutions:</strong></p>
                                            <ul>
                                                <li>Check your internet connection</li>
                                                <li>Try refreshing the page</li>
                                                <li>If you lose connection, log back in - your progress should be saved</li>
                                                <li>Contact your teacher immediately if you cannot reconnect</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                            <i class="fas fa-exclamation-triangle me-2"></i>Submission Problems
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <h5>Problem: Cannot submit exam or submission fails</h5>
                                            <p><strong>Solutions:</strong></p>
                                            <ul>
                                                <li>Try clicking the submit button again</li>
                                                <li>Check your internet connection</li>
                                                <li>Don't close the browser window - wait for confirmation</li>
                                                <li>If submission fails repeatedly, contact your teacher immediately</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-tip mt-4">
                                <h5><i class="fas fa-phone me-2"></i>Need More Help?</h5>
                                <p>If you continue to experience issues:</p>
                                <ul>
                                    <li>Contact your teacher or exam administrator</li>
                                    <li>Provide details about the error message (if any)</li>
                                    <li>Mention what browser you're using</li>
                                    <li>Describe what you were doing when the problem occurred</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4 pt-4 border-top">
                    <a href="index.php" class="btn btn-manual me-2">
                        <i class="fas fa-home me-2"></i>Go to Exam Portal
                    </a>
                    <a href="admin_manual.php" class="btn btn-manual">
                        <i class="fas fa-user-shield me-2"></i>Admin Manual
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>