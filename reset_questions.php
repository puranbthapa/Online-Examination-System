<?php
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

// Clear existing questions
if ($conn->query("DELETE FROM questions")) {
    echo "Existing questions cleared successfully.<br>";
} else {
    echo "Error clearing questions: " . $conn->error . "<br>";
}

// Reset auto-increment
if ($conn->query("ALTER TABLE questions AUTO_INCREMENT = 1")) {
    echo "Auto-increment reset successfully.<br>";
} else {
    echo "Error resetting auto-increment: " . $conn->error . "<br>";
}

echo "<p><a href='setup_database.php'>Click here to run setup again</a></p>";

$conn->close();
?>