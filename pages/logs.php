<?php
/**
 * Logs Viewer Page
 * Display activity logs with filtering and export
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require authentication
requireLogin();

// Get filter parameters
$filters = [];
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
$perPage = LOGS_PER_PAGE;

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

// Get logs and count
$offset = ($page - 1) * $perPage;
$logs = getLogs($filters, $perPage, $offset);
$totalLogs = countLogs($filters);
$totalPages = ceil($totalLogs / $perPage);

// Get devices and users for filter dropdowns
$devices = getAllDevices();
$users = getAllUsers();
$username = getCurrentUsername();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="logs.php">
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
                    <i class="fas fa-clipboard-list me-2"></i>Activity Logs
                </h2>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-filter me-2"></i>Filters
            </div>
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="filter_device" class="form-label">Device</label>
                        <select class="form-select" id="filter_device" name="device_id">
                            <option value="">All Devices</option>
                            <?php foreach ($devices as $device): ?>
                                <option value="<?php echo $device['id']; ?>" 
                                        <?php echo (isset($_GET['device_id']) && $_GET['device_id'] == $device['id']) ? 'selected' : ''; ?>>
                                    <?php echo clean($device['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="filter_user" class="form-label">User</label>
                        <select class="form-select" id="filter_user" name="user_id">
                            <option value="">All Users</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>" 
                                        <?php echo (isset($_GET['user_id']) && $_GET['user_id'] == $user['id']) ? 'selected' : ''; ?>>
                                    <?php echo clean($user['username']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Keyword..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                        <a href="logs.php" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Clear Filters
                        </a>
                        <a href="../ajax/export_logs.php?<?php echo http_build_query($filters); ?>" 
                           class="btn btn-success">
                            <i class="fas fa-file-csv me-2"></i>Export to CSV
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Logs Table Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>Log Entries</span>
                <span class="badge bg-primary"><?php echo $totalLogs; ?> total</span>
            </div>
            <div class="card-body">
                <?php if (empty($logs)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No logs found matching your criteria.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="10%">ID</th>
                                    <th width="20%">User</th>
                                    <th width="25%">Device</th>
                                    <th width="15%">Action</th>
                                    <th width="30%">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody id="logs-table-body">
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?php echo $log['id']; ?></td>
                                        <td>
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            <?php echo clean($log['username']); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-snowflake me-2 text-info"></i>
                                            <?php echo clean($log['device_name']); ?>
                                        </td>
                                        <td>
                                            <?php if ($log['action'] == 'ON'): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-power-off me-1"></i>ON
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-stop me-1"></i>OFF
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-clock me-2 text-muted"></i>
                                            <?php echo date('M d, Y h:i A', strtotime($log['timestamp'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav>
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $page - 1])); ?>">
                                        Previous
                                    </a>
                                </li>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == 1 || $i == $totalPages || abs($i - $page) <= 2): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $i])); ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php elseif (abs($i - $page) == 3): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($filters, ['page' => $page + 1])); ?>">
                                        Next
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        
                        <p class="text-center text-muted">
                            Page <?php echo $page; ?> of <?php echo $totalPages; ?> 
                            (Showing <?php echo count($logs); ?> of <?php echo $totalLogs; ?> entries)
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
