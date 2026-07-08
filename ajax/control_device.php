<?php
/**
 * AJAX Endpoint - Device Control
 * Handles device ON/OFF commands
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/sms_gateway.php';

// Set JSON response header
header('Content-Type: application/json');

// Check authentication
if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required'
    ]);
    exit;
}

// Validate request method
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Get and validate input
$deviceId = filter_input(INPUT_POST, 'device_id', FILTER_VALIDATE_INT);
$action = trim(filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS));

if (!$deviceId || !$action) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters'
    ]);
    exit;
}

// Validate action value
if (!in_array($action, ['ON', 'OFF'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action. Must be ON or OFF'
    ]);
    exit;
}

// Get device details
$device = getDeviceById($deviceId);

if (!$device) {
    echo json_encode([
        'success' => false,
        'message' => 'Device not found'
    ]);
    exit;
}

// Format SMS command
$command = formatDeviceCommand($action);

// Send SMS
$smsResult = sendSMS($device['phone_number'], $command);

if ($smsResult['success']) {
    // Update device status in database
    updateDeviceStatus($deviceId, $action);
    
    // Log the action
    $userId = getCurrentUserId();
    addLog($userId, $deviceId, $action);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => "Device turned {$action} successfully",
        'device' => [
            'id' => $device['id'],
            'name' => $device['name'],
            'status' => $action,
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    // SMS sending failed
    echo json_encode([
        'success' => false,
        'message' => $smsResult['message']
    ]);
}
?>
