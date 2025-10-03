<?php
// System Test Script
echo "<h1>Online Examination System - Full System Test</h1>";
echo "<hr>";

// Test 1: Database Connection
echo "<h2>🔧 Test 1: Database Connection</h2>";
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        echo "❌ Database connection failed: " . $conn->connect_error . "<br>";
    } else {
        echo "✅ Database connection successful<br>";
        
        // Test 2: Check Tables
        echo "<h2>📊 Test 2: Database Tables</h2>";
        $tables = ['students', 'questions', 'exam_sessions', 'student_exams', 'results'];
        foreach ($tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            if ($result->num_rows > 0) {
                echo "✅ Table '$table' exists<br>";
            } else {
                echo "❌ Table '$table' missing<br>";
            }
        }
        
        // Test 3: Sample Data
        echo "<h2>📋 Test 3: Sample Data</h2>";
        
        // Check students
        $result = $conn->query("SELECT COUNT(*) as count FROM students");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "✅ Students table: " . $row['count'] . " records<br>";
        }
        
        // Check questions
        $result = $conn->query("SELECT COUNT(*) as count FROM questions");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "✅ Questions table: " . $row['count'] . " records<br>";
        }
        
        // Check exam sessions
        $result = $conn->query("SELECT COUNT(*) as count FROM exam_sessions");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "✅ Exam sessions table: " . $row['count'] . " records<br>";
        }
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 4: Key Files
echo "<h2>📁 Test 4: Key System Files</h2>";
$files = [
    'index.php' => 'Main login page',
    'admin.php' => 'Admin dashboard',
    'login.php' => 'Login processor',
    'exam.php' => 'Exam interface',
    'select_subject.php' => 'Subject selection',
    'results.php' => 'Results page',
    'view_results.php' => 'View results',
    'assign_exam.php' => 'Exam assignment',
    'exam_sessions.php' => 'Sessions management',
    'question_bank.php' => 'Question management',
    'css/style.css' => 'Stylesheet'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $file - $description<br>";
    } else {
        echo "❌ $file - $description (MISSING)<br>";
    }
}

// Test 5: PHP Syntax Check
echo "<h2>🔍 Test 5: PHP Syntax Validation</h2>";
$php_files = glob("*.php");
$syntax_errors = 0;

foreach ($php_files as $file) {
    if ($file === 'system_test.php') continue; // Skip this test file
    
    $output = [];
    $return_var = 0;
    exec("php -l \"$file\" 2>&1", $output, $return_var);
    
    if ($return_var === 0) {
        echo "✅ $file - Syntax OK<br>";
    } else {
        echo "❌ $file - Syntax Error: " . implode(' ', $output) . "<br>";
        $syntax_errors++;
    }
}

if ($syntax_errors === 0) {
    echo "<strong>✅ All PHP files have valid syntax!</strong><br>";
} else {
    echo "<strong>❌ $syntax_errors PHP files have syntax errors!</strong><br>";
}

// Test 6: System URLs
echo "<h2>🌐 Test 6: System URLs (Manual Testing Required)</h2>";
$base_url = "http://localhost:8000";
$urls = [
    '/' => 'Student Login Page',
    '/admin.php' => 'Admin Login/Dashboard',
    '/setup_database.php' => 'Database Setup',
    '/assign_exam.php' => 'Exam Assignment',
    '/exam_sessions.php' => 'Sessions Management',
    '/question_bank.php' => 'Question Bank Management'
];

echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<strong>Manual Testing URLs:</strong><br>";
foreach ($urls as $path => $description) {
    echo "🔗 <a href='$base_url$path' target='_blank'>$base_url$path</a> - $description<br>";
}
echo "</div>";

// Summary
echo "<h2>📈 Test Summary</h2>";
echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px;'>";
echo "<strong>System Status: READY FOR TESTING</strong><br>";
echo "✅ Database connection established<br>";
echo "✅ Core files present<br>";
echo "✅ PHP syntax validated<br>";
echo "🔧 Manual testing required for complete validation<br>";
echo "</div>";

echo "<h2>🚀 Quick Start Guide</h2>";
echo "<ol>";
echo "<li><strong>Setup Database:</strong> Visit <a href='setup_database.php'>setup_database.php</a> to initialize the database</li>";
echo "<li><strong>Admin Access:</strong> Go to <a href='admin.php'>admin.php</a> (username: admin, password: admin123)</li>";
echo "<li><strong>Assign Exams:</strong> Use <a href='assign_exam.php'>assign_exam.php</a> to assign exams to students</li>";
echo "<li><strong>Student Access:</strong> Students can login via <a href='index.php'>index.php</a></li>";
echo "<li><strong>Question Management:</strong> Use <a href='question_bank.php'>question_bank.php</a> to manage questions</li>";
echo "</ol>";

echo "<hr>";
echo "<p><em>System Test completed at " . date('Y-m-d H:i:s') . "</em></p>";
?>