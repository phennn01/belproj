<?php
/**
 * Dashboard Page
 * Main device control interface
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require authentication
requireLogin();

// Get all devices
$devices = getAllDevices();
$username = getCurrentUsername();

// Get statistics
$todayLogs = countLogs(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-bolt me-2"></i><?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logs.php">
                            <i class="fas fa-clipboard-list me-1"></i>Logs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">
                            <i class="fas fa-cog me-1"></i>Settings
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo clean($username); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="fas fa-tachometer-alt me-2"></i>Device Control Dashboard
                </h2>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">Total Devices</h6>
                                <h2 class="card-title mb-0"><?php echo count($devices); ?></h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-plug fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">Active Devices</h6>
                                <h2 class="card-title mb-0">
                                    <?php echo count(array_filter($devices, function($d) { return $d['status'] == 'ON'; })); ?>
                                </h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-power-off fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">Commands Today</h6>
                                <h2 class="card-title mb-0"><?php echo $todayLogs; ?></h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-paper-plane fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">Max Capacity</h6>
                                <h2 class="card-title mb-0"><?php echo count($devices); ?>/<?php echo MAX_DEVICES; ?></h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-chart-pie fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Control Cards -->
        <div class="row">
            <?php if (empty($devices)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No devices configured. Go to <a href="settings.php" class="alert-link">Settings</a> to add devices.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($devices as $device): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card device-card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-snowflake me-2 text-primary"></i>
                                        <?php echo clean($device['name']); ?>
                                    </h5>
                                    <span class="badge bg-<?php echo $device['status'] == 'ON' ? 'success' : 'secondary'; ?> status-badge">
                                        <?php echo $device['status']; ?>
                                    </span>
                                </div>

                                <div class="device-info mb-3">
                                    <p class="mb-1 small text-muted">
                                        <i class="fas fa-phone me-2"></i>
                                        <?php echo clean($device['phone_number']); ?>
                                    </p>
                                    <p class="mb-0 small text-muted">
                                        <i class="fas fa-clock me-2"></i>
                                        Updated: <?php echo date('M d, Y h:i A', strtotime($device['updated_at'])); ?>
                                    </p>
                                </div>

                                <div class="d-grid gap-2">
                                    <button class="btn btn-success btn-control" 
                                            onclick="controlDevice(<?php echo $device['id']; ?>, 'ON')"
                                            <?php echo $device['status'] == 'ON' ? 'disabled' : ''; ?>>
                                        <i class="fas fa-power-off me-2"></i>Turn ON
                                    </button>
                                    <button class="btn btn-danger btn-control" 
                                            onclick="controlDevice(<?php echo $device['id']; ?>, 'OFF')"
                                            <?php echo $device['status'] == 'OFF' ? 'disabled' : ''; ?>>
                                        <i class="fas fa-stop me-2"></i>Turn OFF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
