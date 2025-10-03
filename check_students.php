<?php
include 'config.php';

echo "<h3>Students in Database:</h3>";
$result = $conn->query("SELECT id, name, roll_number, class FROM students LIMIT 10");
if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Roll Number</th><th>Class</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['roll_number'] . "</td>";
        echo "<td>" . $row['class'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No students found in database.";
}
?>