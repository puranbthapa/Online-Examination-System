<?php
session_start();

// Simple test for submit functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'submit_exam') {
        // Just return success for testing
        echo json_encode(['status' => 'success', 'redirect' => 'results.php', 'debug' => 'Test submit working']);
        exit();
    }
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
?>