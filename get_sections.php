<?php
// Include config for database constants
include 'config.php';

// Database connection using config constants
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sections = [];

if (isset($_GET['class'])) {
    $class = $_GET['class'];
    
    $stmt = $conn->prepare("SELECT DISTINCT section FROM students WHERE class = ? AND section IS NOT NULL AND section != '' ORDER BY section");
    $stmt->bind_param("s", $class);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row['section'];
    }
    
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($sections);

$conn->close();
?>