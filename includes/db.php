<?php
/**
 * Database Connection Module
 * Provides PDO connection to MySQL database
 */

require_once 'config.php';

/**
 * Get database connection using PDO
 * @return PDO Database connection object
 * @throws PDOException If connection fails
 */
function getDbConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        
        // Set PDO attributes for error handling and fetch mode
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        
        return $pdo;
    } catch (PDOException $e) {
        // Log error details server-side
        error_log("Database connection error: " . $e->getMessage());
        
        // Display generic error message to user
        die("Database connection failed. Please contact the administrator.");
    }
}
?>
