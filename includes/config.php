<?php
/**
 * Configuration File
 * Contains database credentials and system-wide constants
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'device_controller');

// GSM Modem Configuration
// Adjust COM port based on your system (check Device Manager in Windows)
define('GSM_PORT', 'COM3');
define('GSM_BAUD_RATE', 9600);

// System Configuration
define('MAX_DEVICES', 5);
define('LOGS_PER_PAGE', 20);

// Session Configuration
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// Application Configuration
define('APP_NAME', 'Device Controller');
define('APP_VERSION', '1.0.0');

// Timezone
date_default_timezone_set('Asia/Manila');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
