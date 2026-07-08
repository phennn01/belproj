<?php
/**
 * Common Utility Functions
 * Provides reusable database operations for devices, users, and logs
 */

require_once 'db.php';

/* ==================== DEVICE FUNCTIONS ==================== */

/**
 * Get all devices from database
 * @return array List of all devices
 */
function getAllDevices() {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->query("SELECT * FROM devices ORDER BY id");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting devices: " . $e->getMessage());
        return [];
    }
}

/**
 * Get device by ID
 * @param int $deviceId Device ID
 * @return array|false Device data or false if not found
 */
function getDeviceById($deviceId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT * FROM devices WHERE id = ?");
        $stmt->execute([$deviceId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting device: " . $e->getMessage());
        return false;
    }
}

/**
 * Add new device
 * @param string $name Device name
 * @param string $phoneNumber Device phone number
 * @return bool True if successful
 */
function addDevice($name, $phoneNumber) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("INSERT INTO devices (name, phone_number) VALUES (?, ?)");
        return $stmt->execute([$name, $phoneNumber]);
    } catch (PDOException $e) {
        error_log("Error adding device: " . $e->getMessage());
        return false;
    }
}

/**
 * Update device details
 * @param int $deviceId Device ID
 * @param string $name Device name
 * @param string $phoneNumber Device phone number
 * @return bool True if successful
 */
function updateDevice($deviceId, $name, $phoneNumber) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("UPDATE devices SET name = ?, phone_number = ? WHERE id = ?");
        return $stmt->execute([$name, $phoneNumber, $deviceId]);
    } catch (PDOException $e) {
        error_log("Error updating device: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete device
 * @param int $deviceId Device ID
 * @return bool True if successful
 */
function deleteDevice($deviceId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("DELETE FROM devices WHERE id = ?");
        return $stmt->execute([$deviceId]);
    } catch (PDOException $e) {
        error_log("Error deleting device: " . $e->getMessage());
        return false;
    }
}

/**
 * Update device status
 * @param int $deviceId Device ID
 * @param string $status New status (ON/OFF)
 * @return bool True if successful
 */
function updateDeviceStatus($deviceId, $status) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("UPDATE devices SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $deviceId]);
    } catch (PDOException $e) {
        error_log("Error updating device status: " . $e->getMessage());
        return false;
    }
}

/* ==================== USER FUNCTIONS ==================== */

/**
 * Get all users from database
 * @return array List of all users
 */
function getAllUsers() {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->query("SELECT id, username, created_at FROM users ORDER BY id");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting users: " . $e->getMessage());
        return [];
    }
}

/**
 * Add new user
 * @param string $username Username
 * @param string $password Plain text password
 * @return bool True if successful
 */
function addUser($username, $password) {
    try {
        $pdo = getDbConnection();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        return $stmt->execute([$username, $hashedPassword]);
    } catch (PDOException $e) {
        error_log("Error adding user: " . $e->getMessage());
        return false;
    }
}

/**
 * Update user details
 * @param int $userId User ID
 * @param string $username Username
 * @param string|null $password Plain text password (null if not changing)
 * @return bool True if successful
 */
function updateUser($userId, $username, $password = null) {
    try {
        $pdo = getDbConnection();
        if ($password) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
            return $stmt->execute([$username, $hashedPassword, $userId]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
            return $stmt->execute([$username, $userId]);
        }
    } catch (PDOException $e) {
        error_log("Error updating user: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete user
 * @param int $userId User ID
 * @return bool True if successful
 */
function deleteUser($userId) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$userId]);
    } catch (PDOException $e) {
        error_log("Error deleting user: " . $e->getMessage());
        return false;
    }
}

/* ==================== LOG FUNCTIONS ==================== */

/**
 * Add activity log entry
 * @param int $userId User ID
 * @param int $deviceId Device ID
 * @param string $action Action performed (ON/OFF)
 * @return bool True if successful
 */
function addLog($userId, $deviceId, $action) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("INSERT INTO logs (user_id, device_id, action) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $deviceId, $action]);
    } catch (PDOException $e) {
        error_log("Error adding log: " . $e->getMessage());
        return false;
    }
}

/**
 * Get logs with filtering and pagination
 * @param array $filters Associative array of filters
 * @param int $limit Number of records per page
 * @param int $offset Starting position
 * @return array List of log entries
 */
function getLogs($filters = [], $limit = 20, $offset = 0) {
    try {
        $pdo = getDbConnection();
        $sql = "SELECT l.*, u.username, d.name as device_name 
                FROM logs l 
                JOIN users u ON l.user_id = u.id 
                JOIN devices d ON l.device_id = d.id 
                WHERE 1=1";
        $params = [];
        
        // Apply filters
        if (!empty($filters['device_id'])) {
            $sql .= " AND l.device_id = ?";
            $params[] = $filters['device_id'];
        }
        
        if (!empty($filters['user_id'])) {
            $sql .= " AND l.user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(l.timestamp) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(l.timestamp) <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.username LIKE ? OR d.name LIKE ?)";
            $searchTerm = "%" . $filters['search'] . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY l.timestamp DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting logs: " . $e->getMessage());
        return [];
    }
}

/**
 * Count total logs matching filters
 * @param array $filters Associative array of filters
 * @return int Total count
 */
function countLogs($filters = []) {
    try {
        $pdo = getDbConnection();
        $sql = "SELECT COUNT(*) as total 
                FROM logs l 
                JOIN users u ON l.user_id = u.id 
                JOIN devices d ON l.device_id = d.id 
                WHERE 1=1";
        $params = [];
        
        // Apply same filters as getLogs()
        if (!empty($filters['device_id'])) {
            $sql .= " AND l.device_id = ?";
            $params[] = $filters['device_id'];
        }
        
        if (!empty($filters['user_id'])) {
            $sql .= " AND l.user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(l.timestamp) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(l.timestamp) <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (u.username LIKE ? OR d.name LIKE ?)";
            $searchTerm = "%" . $filters['search'] . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return (int)$result['total'];
    } catch (PDOException $e) {
        error_log("Error counting logs: " . $e->getMessage());
        return 0;
    }
}

/* ==================== UTILITY FUNCTIONS ==================== */

/**
 * Validate phone number format
 * @param string $phone Phone number
 * @return bool True if valid
 */
function isValidPhoneNumber($phone) {
    // Philippine mobile number format: 09XXXXXXXXX (11 digits)
    return preg_match('/^09[0-9]{9}$/', $phone);
}

/**
 * Sanitize output for HTML display
 * @param string $string String to sanitize
 * @return string Sanitized string
 */
function clean($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
