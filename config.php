<?php
// Configuration file for Online Examination System

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'online_exam_system');

// Exam Configuration
define('EXAM_DURATION', 20); // Duration in minutes
define('TOTAL_QUESTIONS', 10);
define('MARKS_PER_QUESTION', 1);
define('NEGATIVE_MARKING', false);

// Subject and Class Information
define('EXAM_SUBJECT', 'Computer Science');
define('EXAM_CLASS', '8th Grade');
define('SCHOOL_NAME', 'Your School Name');

// Admin Configuration
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Change this in production

// System Configuration
define('SYSTEM_TITLE', 'Online Examination System');
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Grade Thresholds
define('GRADE_EXCELLENT', 90);
define('GRADE_VERY_GOOD', 75);
define('GRADE_GOOD', 60);
define('GRADE_FAIR', 40);

// Timer Warning Thresholds (in minutes)
define('TIMER_WARNING_1', 5); // Orange warning
define('TIMER_WARNING_2', 1); // Red critical warning

// Security Settings
define('PREVENT_BACK_BUTTON', true);
define('AUTO_SUBMIT_ON_TIME_UP', true);
define('SHOW_CORRECT_ANSWERS', true);

// UI Configuration
define('SHOW_PROGRESS_BAR', true);
define('SHOW_QUESTION_PALETTE', true);
define('ALLOW_QUESTION_SKIP', true);
define('SHOW_TIMER', true);

// Result Configuration
define('SHOW_PERCENTAGE', true);
define('SHOW_GRADE', true);
define('ALLOW_RESULT_PRINT', true);
define('SHOW_DETAILED_REVIEW', true);

// Debug Mode (set to false in production)
define('DEBUG_MODE', false);

// Date and Time Format
define('DATE_FORMAT', 'F j, Y');
define('TIME_FORMAT', 'H:i:s');
define('DATETIME_FORMAT', 'F j, Y H:i');

// File Upload Configuration (for future enhancements)
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf']);

// Email Configuration (for future enhancements)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('FROM_EMAIL', 'noreply@yourschool.edu');
define('FROM_NAME', 'Online Examination System');

// Application Information
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Your School IT Department');
define('APP_URL', 'http://localhost/onlineExamSystem/');
define('SUPPORT_EMAIL', 'support@yourschool.edu');

// Color Schemes (CSS custom properties)
$color_schemes = [
    'default' => [
        'primary' => '#4A90E2',
        'secondary' => '#7B68EE',
        'success' => '#28A745',
        'danger' => '#DC3545',
        'warning' => '#FFC107',
        'info' => '#17A2B8'
    ],
    'dark' => [
        'primary' => '#6366f1',
        'secondary' => '#8b5cf6',
        'success' => '#10b981',
        'danger' => '#ef4444',
        'warning' => '#f59e0b',
        'info' => '#06b6d4'
    ],
    'ocean' => [
        'primary' => '#0ea5e9',
        'secondary' => '#06b6d4',
        'success' => '#059669',
        'danger' => '#dc2626',
        'warning' => '#d97706',
        'info' => '#0284c7'
    ]
];

// Current color scheme
define('COLOR_SCHEME', 'default');

// Features Toggle
$features = [
    'question_randomization' => false,
    'multiple_attempts' => false,
    'partial_scoring' => false,
    'time_extension' => false,
    'plagiarism_detection' => false,
    'proctoring' => false,
    'mobile_app' => false,
    'offline_mode' => false
];

// Question Types (for future enhancements)
$question_types = [
    'multiple_choice' => true,
    'true_false' => false,
    'fill_blanks' => false,
    'essay' => false,
    'matching' => false,
    'ordering' => false
];

// Language Support (for future enhancements)
$supported_languages = [
    'en' => 'English',
    'hi' => 'Hindi',
    'es' => 'Spanish',
    'fr' => 'French'
];

define('DEFAULT_LANGUAGE', 'en');

// Cache Configuration
define('ENABLE_CACHE', false);
define('CACHE_DURATION', 3600); // 1 hour

// Logging Configuration
define('ENABLE_LOGGING', true);
define('LOG_FILE', 'logs/exam_system.log');
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR

// Backup Configuration
define('AUTO_BACKUP', false);
define('BACKUP_INTERVAL', '24'); // hours
define('BACKUP_LOCATION', 'backups/');

// Performance Settings
define('ENABLE_COMPRESSION', true);
define('MINIFY_CSS', false);
define('MINIFY_JS', false);

// Social Features (for future enhancements)
define('ENABLE_LEADERBOARD', false);
define('ENABLE_ACHIEVEMENTS', false);
define('ENABLE_CERTIFICATES', false);

// API Configuration (for future mobile app)
define('ENABLE_API', false);
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 100); // requests per hour

// Maintenance Mode
define('MAINTENANCE_MODE', false);
define('MAINTENANCE_MESSAGE', 'System is under maintenance. Please try again later.');

// Helper function to get configuration values
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

// Helper function to check if feature is enabled
function isFeatureEnabled($feature) {
    global $features;
    return isset($features[$feature]) ? $features[$feature] : false;
}

// Helper function to get color scheme
function getColorScheme() {
    global $color_schemes;
    $scheme = getConfig('COLOR_SCHEME', 'default');
    return isset($color_schemes[$scheme]) ? $color_schemes[$scheme] : $color_schemes['default'];
}

// Environment detection
function isProduction() {
    return !getConfig('DEBUG_MODE', false);
}

function isDevelopment() {
    return getConfig('DEBUG_MODE', false);
}

// Version information
function getSystemInfo() {
    return [
        'version' => getConfig('APP_VERSION'),
        'author' => getConfig('APP_AUTHOR'),
        'php_version' => PHP_VERSION,
        'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'database' => 'MySQL ' . (function_exists('mysqli_get_server_version') ? 'Available' : 'Not Available')
    ];
}

// Time zone setting
date_default_timezone_set('Asia/Kolkata'); // Change as per your location

// Error reporting based on environment
if (isDevelopment()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session configuration
ini_set('session.gc_maxlifetime', getConfig('SESSION_TIMEOUT', 3600));
ini_set('session.cookie_lifetime', getConfig('SESSION_TIMEOUT', 3600));

// Security headers (for production)
if (isProduction()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
?>