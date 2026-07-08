<?php
/**
 * AJAX Endpoint - Export Logs to CSV
 * Generates CSV file of filtered logs
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Check authentication
if (!isLoggedIn()) {
    die('Authentication required');
}

// Get filter parameters
$filters = [];

if (!empty($_GET['device_id'])) {
    $filters['device_id'] = filter_input(INPUT_GET, 'device_id', FILTER_VALIDATE_INT);
}
if (!empty($_GET['user_id'])) {
    $filters['user_id'] = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);
}
if (!empty($_GET['date_from'])) {
    $filters['date_from'] = trim(filter_input(INPUT_GET, 'date_from', FILTER_SANITIZE_SPECIAL_CHARS));
}
if (!empty($_GET['date_to'])) {
    $filters['date_to'] = trim(filter_input(INPUT_GET, 'date_to', FILTER_SANITIZE_SPECIAL_CHARS));
}
if (!empty($_GET['search'])) {
    $filters['search'] = trim(filter_input(INPUT_GET, 'search', FILTER_SANITIZE_SPECIAL_CHARS));
}

// Get all logs matching filters (no pagination for export)
$logs = getLogs($filters, 10000, 0);

// Generate filename with timestamp
$filename = 'logs_' . date('Ymd_His') . '.csv';

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Open output stream
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, ['ID', 'User', 'Device', 'Action', 'Timestamp']);

// Write data rows
foreach ($logs as $log) {
    fputcsv($output, [
        $log['id'],
        $log['username'],
        $log['device_name'],
        $log['action'],
        date('Y-m-d H:i:s', strtotime($log['timestamp']))
    ]);
}

// Close output stream
fclose($output);
exit;
?>
