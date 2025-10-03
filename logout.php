<?php
session_start();

// Clear all session data
session_unset();
session_destroy();

// Redirect to login page with success message
header("Location: index.php?message=You have been logged out successfully");
exit();
?>