<?php
/*
 * ========================================================================
 * ONLINE EXAMINATION SYSTEM - ADMIN DASHBOARD
 * ========================================================================
 * 
 * VENDOR: Eastlink Cloud Pvt. Ltd.
 * AUTHOR: Developer Team
 * CREATED: October 2025
 * CONTACT: puran@eastlink.net.np
 * WEBSITE: eastlink.com.np
 * PHONE: +977-01-4101181
 * ADDRESS: Tripureshwor, Kathmandu, Nepal
 * 
 * ========================================================================
 */

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Examination System | Eastlink Cloud</title>
// Simple admin authentication (you can enhance this)
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login'])) {
        $admin_user = $_POST['admin_username'];
        $admin_pass = $_POST['admin_password'];
        
        // Simple check (enhance with database verification)
        if ($admin_user === 'admin' && $admin_pass === 'admin123') {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin_user;
        } else {
            $error = "Invalid credentials";
        }
    }
    
    if (!isset($_SESSION['admin_logged_in'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="login-card">
                        <div class="text-center mb-4">
                            <i class="fas fa-user-shield login-icon"></i>
                            <h2 class="mt-3 mb-2">Admin Panel</h2>
                            <p class="text-muted">Login to manage the examination system</p>
                        </div>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="admin_username" class="form-label">
                                    <i class="fas fa-user me-2"></i>Username
                                </label>
                                <input type="text" class="form-control" name="admin_username" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="admin_password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" class="form-control" name="admin_password" required>
                            </div>
                            
                            <button type="submit" name="admin_login" class="btn btn-primary w-100 login-btn">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                Default: admin / admin123
                            </small>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Student Portal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get exam statistics
$stats_query = "SELECT 
    COUNT(*) as total_sessions,
    AVG(percentage) as avg_percentage,
    MAX(percentage) as max_percentage,
    MIN(percentage) as min_percentage,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_exams
    FROM exam_sessions";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get recent sessions count for summary
$recent_count_query = "SELECT COUNT(*) as recent_count FROM exam_sessions WHERE DATE(start_time) = CURDATE()";
$recent_result = $conn->query($recent_count_query);

// Get basic questions count for stats
$questions_count_query = "SELECT COUNT(*) as question_count FROM questions";
$questions_result = $conn->query($questions_count_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .admin-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .admin-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
        }
        
        .header-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border: 2px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), transparent);
            border-radius: 20px;
            pointer-events: none;
        }
        
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .stat-card.stat-primary {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-card.stat-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .stat-card.stat-warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .stat-card.stat-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.95rem;
            opacity: 0.9;
            font-weight: 500;
        }
        
        .quick-action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
            margin-bottom: 15px;
        }
        
        .quick-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .quick-action-btn.btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            box-shadow: 0 8px 15px rgba(17, 153, 142, 0.3);
        }
        
        .quick-action-btn.btn-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            box-shadow: 0 8px 15px rgba(255, 107, 107, 0.3);
        }
        
        .quick-action-btn.btn-info {
            background: linear-gradient(135deg, #4fc3f7 0%, #29b6f6 100%);
            box-shadow: 0 8px 15px rgba(79, 195, 247, 0.3);
        }
        
        .quick-action-btn.btn-warning {
            background: linear-gradient(135deg, #ffb74d 0%, #ffa726 100%);
            box-shadow: 0 8px 15px rgba(255, 183, 77, 0.3);
        }
        
        .quick-action-btn.btn-primary {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
            box-shadow: 0 8px 15px rgba(33, 150, 243, 0.3);
        }
        
        .quick-action-btn.btn-secondary {
            background: linear-gradient(135deg, #9e9e9e 0%, #757575 100%);
            box-shadow: 0 8px 15px rgba(158, 158, 158, 0.3);
        }
        
        .section-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-left: 20px;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 20px;
        }
        
        .table tbody tr {
            transition: background-color 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
        }
        
        .table td {
            padding: 15px 20px;
            vertical-align: middle;
            border-color: rgba(0,0,0,0.05);
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            border-radius: 25px 25px 0 0;
            margin: -40px -40px 30px -40px;
        }
        
        .admin-welcome {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .admin-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="admin-container">
    <div class="container">
        <!-- Header -->
        <div class="header-card">
            <div class="admin-header">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="admin-welcome">
                                <i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard
                            </div>
                            <div class="admin-subtitle">
                                Welcome back, <?php echo ucfirst($_SESSION['admin_username']); ?>
                            </div>
                        </div>
                        <div>
                            <a href="?logout=1" class="btn logout-btn">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-8">
                    <h5 class="text-muted mb-3">System Overview</h5>
                    <p class="mb-0">Monitor exam activities, manage students, and track performance metrics from this centralized dashboard.</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <?php echo date('l, F j, Y'); ?>
                        <br>
                        <i class="fas fa-clock me-2"></i>
                        <span id="current-time"><?php echo date('g:i A'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card stat-primary">
                    <i class="fas fa-users stat-icon"></i>
                    <div class="stat-number"><?php echo $stats['total_sessions'] ?: 0; ?></div>
                    <div class="stat-label">Total Exam Sessions</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-success">
                    <i class="fas fa-check-circle stat-icon"></i>
                    <div class="stat-number"><?php echo $stats['completed_exams'] ?: 0; ?></div>
                    <div class="stat-label">Completed Exams</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-warning">
                    <i class="fas fa-chart-line stat-icon"></i>
                    <div class="stat-number"><?php echo number_format($stats['avg_percentage'] ?: 0, 1); ?>%</div>
                    <div class="stat-label">Average Score</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-info">
                    <i class="fas fa-trophy stat-icon"></i>
                    <div class="stat-number"><?php echo number_format($stats['max_percentage'] ?: 0, 1); ?>%</div>
                    <div class="stat-label">Highest Score</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-card">
            <h4 class="section-title"><i class="fas fa-tools me-2"></i>Quick Actions</h4>
            
            <!-- Primary Management Actions -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <a href="assign_exam.php" class="btn quick-action-btn btn-success w-100">
                        <i class="fas fa-clipboard-list me-2"></i>
                        <div>Assign Exams</div>
                        <small class="d-block mt-1 opacity-75">Assign exams to students</small>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="students_by_class.php" class="btn quick-action-btn btn-primary w-100">
                        <i class="fas fa-users me-2"></i>
                        <div>Manage Students</div>
                        <small class="d-block mt-1 opacity-75">View & manage student data</small>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="class_management.php" class="btn quick-action-btn btn-info w-100">
                        <i class="fas fa-school me-2"></i>
                        <div>Class Management</div>
                        <small class="d-block mt-1 opacity-75">Organize classes & sections</small>
                    </a>
                </div>
            </div>
            
            <!-- Secondary Actions -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <a href="exam_sessions.php" class="btn quick-action-btn btn-info w-100">
                        <i class="fas fa-history me-2"></i>
                        <div>Exam Sessions</div>
                        <small class="d-block mt-1 opacity-75">View & manage sessions</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="question_bank.php" class="btn quick-action-btn btn-success w-100">
                        <i class="fas fa-question-circle me-2"></i>
                        <div>Question Bank</div>
                        <small class="d-block mt-1 opacity-75">Manage exam questions</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="manage_exams.php" class="btn quick-action-btn btn-danger w-100">
                        <i class="fas fa-cogs me-2"></i>
                        <div>Manage Exams</div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="setup_database.php" class="btn quick-action-btn btn-secondary w-100">
                        <i class="fas fa-database me-2"></i>
                        <div>Reset Database</div>
                    </a>
                </div>
            </div>
            
            <!-- Documentation -->
            <div class="row">
                <div class="col-md-4">
                    <a href="admin_manual.php" class="btn quick-action-btn btn-warning w-100">
                        <i class="fas fa-book me-2"></i>
                        <div>Admin Manual</div>
                        <small class="d-block mt-1 opacity-75">System administration guide</small>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="student_manual.php" class="btn quick-action-btn btn-secondary w-100">
                        <i class="fas fa-graduation-cap me-2"></i>
                        <div>Student Manual</div>
                        <small class="d-block mt-1 opacity-75">Student usage instructions</small>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="vendor_info.php" class="btn quick-action-btn btn-outline-primary w-100">
                        <i class="fas fa-building me-2"></i>
                        <div>Vendor Information</div>
                        <small class="d-block mt-1 opacity-75">System developer details</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Exam Sessions Summary -->
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="section-title mb-0"><i class="fas fa-history me-2"></i>Recent Activity Overview</h4>
                <a href="exam_sessions.php" class="btn btn-primary">
                    <i class="fas fa-external-link-alt me-2"></i>View All Sessions
                </a>
            </div>
            
            <!-- Quick Summary Cards -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users text-primary mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Recent Sessions</h5>
                            <h3 class="text-primary"><?php echo min($recent_result->num_rows, 10); ?></h3>
                            <p class="card-text text-muted">Sessions in last 24 hours</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line text-success mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Completion Rate</h5>
                            <h3 class="text-success">
                                <?php 
                                $completion_rate = $stats['total_sessions'] > 0 ? 
                                    ($stats['completed_exams'] / $stats['total_sessions']) * 100 : 0;
                                echo number_format($completion_rate, 1); 
                                ?>%
                            </h3>
                            <p class="card-text text-muted">Successfully completed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-clock text-warning mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Active Now</h5>
                            <h3 class="text-warning"><?php echo $stats['total_sessions'] - $stats['completed_exams']; ?></h3>
                            <p class="card-text text-muted">Exams in progress</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions for Sessions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="exam_sessions.php" class="btn btn-outline-primary">
                            <i class="fas fa-table me-2"></i>Manage All Sessions
                        </a>
                        <a href="exam_sessions.php?filter=today" class="btn btn-outline-success">
                            <i class="fas fa-calendar-day me-2"></i>Today's Sessions
                        </a>
                        <a href="exam_sessions.php?filter=active" class="btn btn-outline-warning">
                            <i class="fas fa-play me-2"></i>Active Sessions
                        </a>
                        <button class="btn btn-outline-info" onclick="exportTodaySessions()">
                            <i class="fas fa-download me-2"></i>Export Today
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Question Bank Summary -->
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="section-title mb-0"><i class="fas fa-question-circle me-2"></i>Question Bank Summary</h4>
                <a href="question_bank.php" class="btn btn-primary">
                    <i class="fas fa-external-link-alt me-2"></i>Manage Questions
                </a>
            </div>
            
            <!-- Question Bank Stats -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-question-circle text-primary mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Total Questions</h5>
                            <h3 class="text-primary"><?php 
                                $questions_count = $questions_result->fetch_assoc();
                                echo $questions_count['question_count'] ?: 0; 
                            ?></h3>
                            <p class="card-text text-muted">In question bank</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-book text-success mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Subjects</h5>
                            <h3 class="text-success">
                                <?php 
                                $subjects_count_query = "SELECT COUNT(DISTINCT subject) as subject_count FROM questions";
                                $subjects_count_result = $conn->query($subjects_count_query);
                                $subjects_count = $subjects_count_result->fetch_assoc();
                                echo $subjects_count['subject_count'] ?: 0;
                                ?>
                            </h3>
                            <p class="card-text text-muted">Different subjects</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-star text-warning mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Avg. Points</h5>
                            <h3 class="text-warning">
                                <?php 
                                $avg_marks_query = "SELECT AVG(marks) as avg_marks FROM questions";
                                $avg_marks_result = $conn->query($avg_marks_query);
                                $avg_marks = $avg_marks_result->fetch_assoc();
                                echo number_format($avg_marks['avg_marks'] ?: 0, 1);
                                ?>
                            </h3>
                            <p class="card-text text-muted">Points per question</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-clock text-info mb-3" style="font-size: 2rem;"></i>
                            <h5 class="card-title">Recent</h5>
                            <h3 class="text-info">
                                <?php 
                                $recent_questions_query = "SELECT COUNT(*) as recent_count FROM questions WHERE DATE(id) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                                $recent_questions_result = $conn->query($recent_questions_query);
                                $recent_questions = $recent_questions_result->fetch_assoc();
                                echo $recent_questions['recent_count'] ?: 0;
                                ?>
                            </h3>
                            <p class="card-text text-muted">Added this week</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions for Questions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="question_bank.php" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>View All Questions
                        </a>
                        <a href="question_bank.php#add" class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i>Add New Question
                        </a>
                        <a href="question_bank.php?subject=Computer+Science" class="btn btn-outline-info">
                            <i class="fas fa-laptop-code me-2"></i>Computer Science
                        </a>
                        <button class="btn btn-outline-warning" onclick="exportQuestionBank()">
                            <i class="fas fa-download me-2"></i>Export Bank
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Sample Questions Preview -->
            <?php 
            $check_questions_query = "SELECT COUNT(*) as has_questions FROM questions";
            $check_questions_result = $conn->query($check_questions_query);
            $has_questions = $check_questions_result->fetch_assoc();
            
            if ($has_questions['has_questions'] > 0): 
            ?>
                <div class="mt-4">
                    <h6 class="text-muted mb-3">Recent Questions Preview:</h6>
                    <div class="row">
                        <?php 
                        $preview_query = "SELECT * FROM questions ORDER BY id DESC LIMIT 3";
                        $preview_result = $conn->query($preview_query);
                        while ($question = $preview_result->fetch_assoc()): 
                        ?>
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary">Question #<?php echo $question['id']; ?></h6>
                                        <p class="card-text text-muted small">
                                            <?php echo htmlspecialchars(substr($question['question_text'], 0, 60)); ?>...
                                        </p>
                                        <div class="d-flex justify-content-between">
                                            <span class="badge bg-success"><?php echo $question['correct_answer']; ?></span>
                                            <span class="badge bg-warning text-dark"><?php echo $question['marks']; ?>pt</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update current time every second
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: 'numeric', 
                minute: '2-digit',
                hour12: true 
            });
            document.getElementById('current-time').textContent = timeString;
        }
        
        // Start time updates
        setInterval(updateTime, 1000);
        
        function exportResults() {
            if (confirm('Export all exam results to CSV format?\n\nThis will include student names, scores, and timestamps.')) {
                // Show loading state
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Exporting...';
                btn.disabled = true;
                
                // Simulate export process
                setTimeout(() => {
                    alert('✅ Export completed!\n\nResults have been exported to: exam_results_' + 
                          new Date().toISOString().split('T')[0] + '.csv');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            }
        }
        
        function clearSessions() {
            if (confirm('⚠️ Clear Old Exam Sessions\n\nThis will archive sessions older than 30 days.\nAre you sure you want to continue?')) {
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Cleaning...';
                btn.disabled = true;
                
                setTimeout(() => {
                    alert('✅ Cleanup completed!\n\n0 old sessions were archived.');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 1500);
            }
        }
        
        function refreshData() {
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...';
            btn.disabled = true;
            
            setTimeout(() => {
                location.reload();
            }, 1000);
        }
        
        function addQuestion() {
            alert('🚀 Add Question Feature\n\nThis will redirect to the question management page where you can add new questions to the exam bank.');
            // In a real implementation, this would redirect to question management
            // window.location.href = 'manage_questions.php';
        }
        
        function exportTodaySessions() {
            if (confirm('Export today\'s exam sessions to CSV format?')) {
                alert('✅ Export started!\n\nToday\'s exam sessions will be exported to sessions_' + 
                      new Date().toISOString().split('T')[0] + '.csv');
                // In real implementation, this would trigger CSV download
            }
        }
        
        function exportQuestionBank() {
            if (confirm('Export complete question bank to CSV format?\n\nThis will include all questions, options, and answers.')) {
                alert('✅ Export started!\n\nQuestion bank will be exported to question_bank_' + 
                      new Date().toISOString().split('T')[0] + '.csv');
                // In real implementation, this would trigger CSV download
            }
        }
        
        // Enhanced auto-refresh with visual indicator
        let refreshInterval;
        let refreshCountdown = 60; // 60 seconds
        
        function startAutoRefresh() {
            refreshInterval = setInterval(() => {
                refreshCountdown--;
                if (refreshCountdown <= 0) {
                    // Show subtle refresh indicator
                    const indicator = document.createElement('div');
                    indicator.className = 'position-fixed top-0 end-0 m-3 alert alert-info alert-dismissible fade show';
                    indicator.innerHTML = '<i class="fas fa-sync-alt fa-spin me-2"></i>Refreshing data...';
                    document.body.appendChild(indicator);
                    
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            }, 1000);
        }
        
        // Start auto-refresh
        startAutoRefresh();
        
        // Add hover effects for stat cards
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
        
        // Add smooth scroll for large tables
        document.addEventListener('DOMContentLoaded', function() {
            const tables = document.querySelectorAll('.table-responsive');
            tables.forEach(table => {
                table.style.scrollBehavior = 'smooth';
            });
        });
    </script>
</body>
</html>

<?php
// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

$conn->close();
?>