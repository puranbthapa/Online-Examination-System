<?php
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

// Sample exams data
$sample_exams = [
    [
        'title' => 'Class 6 Mathematics Mid-term Exam',
        'subject' => 'Mathematics',
        'class' => '6',
        'duration_minutes' => 30,
        'total_questions' => 5,
        'start_date' => date('Y-m-d H:i:s'),
        'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
        'instructions' => 'This is a mid-term mathematics exam for Class 6 students. Please read all questions carefully and select the best answer.',
        'status' => 'active'
    ],
    [
        'title' => 'Computer Science Basics Quiz',
        'subject' => 'Computer Science',
        'class' => '8',
        'duration_minutes' => 25,
        'total_questions' => 5,
        'start_date' => date('Y-m-d H:i:s'),
        'end_date' => date('Y-m-d H:i:s', strtotime('+15 days')),
        'instructions' => 'Test your knowledge of computer science fundamentals. This quiz covers basic concepts of computing.',
        'status' => 'active'
    ],
    [
        'title' => 'Science Chapter 1-3 Test',
        'subject' => 'Science',
        'class' => '7',
        'duration_minutes' => 40,
        'total_questions' => 5,
        'start_date' => date('Y-m-d H:i:s'),
        'end_date' => date('Y-m-d H:i:s', strtotime('+20 days')),
        'instructions' => 'This test covers chapters 1-3 of your science textbook. Focus on the key concepts discussed in class.',
        'status' => 'active'
    ],
    [
        'title' => 'English Grammar Assessment',
        'subject' => 'English',
        'class' => '6',
        'duration_minutes' => 20,
        'total_questions' => 5,
        'start_date' => date('Y-m-d H:i:s'),
        'end_date' => date('Y-m-d H:i:s', strtotime('+25 days')),
        'instructions' => 'Assessment of English grammar concepts including parts of speech, sentence structure, and vocabulary.',
        'status' => 'active'
    ],
    [
        'title' => 'Geography Quiz - India',
        'subject' => 'Social Studies',
        'class' => '6',
        'duration_minutes' => 15,
        'total_questions' => 5,
        'start_date' => date('Y-m-d H:i:s'),
        'end_date' => date('Y-m-d H:i:s', strtotime('+10 days')),
        'instructions' => 'Test your knowledge about Indian geography including states, rivers, and major landmarks.',
        'status' => 'active'
    ]
];

// Insert sample exams
$inserted = 0;
foreach ($sample_exams as $exam) {
    $stmt = $conn->prepare("INSERT INTO exams (title, subject, class, duration_minutes, total_questions, start_date, end_date, instructions, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssiissss", 
        $exam['title'], 
        $exam['subject'], 
        $exam['class'], 
        $exam['duration_minutes'], 
        $exam['total_questions'], 
        $exam['start_date'], 
        $exam['end_date'], 
        $exam['instructions'], 
        $exam['status']
    );
    
    if ($stmt->execute()) {
        $inserted++;
        echo "✅ Inserted: " . $exam['title'] . "<br>";
    } else {
        echo "❌ Error inserting: " . $exam['title'] . " - " . $conn->error . "<br>";
    }
    $stmt->close();
}

echo "<br><strong>Summary:</strong> $inserted out of " . count($sample_exams) . " sample exams inserted successfully!<br>";
echo "<br><a href='manage_exams.php' class='btn btn-primary'>View Manage Exams</a> ";
echo "<a href='index.php' class='btn btn-success'>Go to Student Portal</a>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sample Exams Setup</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: 50px auto;
        }
        .btn { margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">
            <i class="fas fa-database me-2"></i>Sample Exams Setup
        </h2>
        <div class="setup-results">
            <!-- PHP output appears above -->
        </div>
    </div>
</body>
</html>