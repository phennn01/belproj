<?php
/**
 * Settings Page
 * Device and User Management
 */

require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require authentication
requireLogin();

$error = '';
$success = '';

// Handle Device Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = trim(filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS));
    
    // ADD DEVICE
    if ($action == 'add_device') {
        $name = trim(filter_input(INPUT_POST, 'device_name', FILTER_SANITIZE_SPECIAL_CHARS));
        $phone = trim(filter_input(INPUT_POST, 'device_phone', FILTER_SANITIZE_SPECIAL_CHARS));
        
        if (empty($name) || empty($phone)) {
            $error = 'Please fill in all device fields';
        } elseif (!isValidPhoneNumber($phone)) {
            $error = 'Invalid phone number format. Use format: 09XXXXXXXXX';
        } elseif (count(getAllDevices()) >= MAX_DEVICES) {
            $error = 'Maximum number of devices (' . MAX_DEVICES . ') reached';
        } else {
            if (addDevice($name, $phone)) {
                $success = 'Device added successfully';
            } else {
                $error = 'Failed to add device';
            }
        }
    }
    
    // EDIT DEVICE
    elseif ($action == 'edit_device') {
        $id = filter_input(INPUT_POST, 'device_id', FILTER_VALIDATE_INT);
        $name = trim(filter_input(INPUT_POST, 'device_name', FILTER_SANITIZE_SPECIAL_CHARS));
        $phone = trim(filter_input(INPUT_POST, 'device_phone', FILTER_SANITIZE_SPECIAL_CHARS));
        
        if (empty($name) || empty($phone)) {
            $error = 'Please fill in all device fields';
        } elseif (!isValidPhoneNumber($phone)) {
            $error = 'Invalid phone number format. Use format: 09XXXXXXXXX';
        } else {
            if (updateDevice($id, $name, $phone)) {
                $success = 'Device updated successfully';
            } else {
                $error = 'Failed to update device';
            }
        }
    }
    
    // DELETE DEVICE
    elseif ($action == 'delete_device') {
        $id = filter_input(INPUT_POST, 'device_id', FILTER_VALIDATE_INT);
        if (deleteDevice($id)) {
            $success = 'Device deleted successfully';
        } else {
            $error = 'Failed to delete device';
        }
    }
    
    // ADD USER
    elseif ($action == 'add_user') {
        $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
        $password = $_POST['password'] ?? ''; // Don't sanitize password
        
        if (empty($username) || empty($password)) {
            $error = 'Please fill in all user fields';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } else {
            if (addUser($username, $password)) {
                $success = 'User added successfully';
            } else {
                $error = 'Failed to add user (username may already exist)';
            }
        }
    }
    
    // EDIT USER
    elseif ($action == 'edit_user') {
        $id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
        $password = $_POST['password'] ?? ''; // Don't sanitize password
        
        if (empty($username)) {
            $error = 'Username is required';
        } else {
            // Update with or without password
            $newPassword = !empty($password) ? $password : null;
            if (updateUser($id, $username, $newPassword)) {
                $success = 'User updated successfully';
            } else {
                $error = 'Failed to update user';
            }
        }
    }
    
    // DELETE USER
    elseif ($action == 'delete_user') {
        $id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        if (deleteUser($id)) {
            $success = 'User deleted successfully';
        } else {
            $error = 'Failed to delete user';
        }
    }
}

// Get devices and users
$devices = getAllDevices();
$users = getAllUsers();
$username = getCurrentUsername();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link" href="logs.php">
                            <i class="fas fa-clipboard-list me-1"></i>Logs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="settings.php">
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
                    <i class="fas fa-cog me-2"></i>Settings
                </h2>
            </div>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Device Management -->
            <div class="col-lg-6">
                <div class="settings-section">
                    <h4><i class="fas fa-plug me-2"></i>Device Management</h4>
                    
                    <!-- Add Device Form -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-3 text-muted">Add New Device</h6>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="add_device">
                                <div class="mb-3">
                                    <label class="form-label">Device Name</label>
                                    <input type="text" name="device_name" class="form-control" 
                                           placeholder="e.g., Living Room AC" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="device_phone" class="form-control" 
                                           placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" required>
                                    <small class="text-muted">Format: 09XXXXXXXXX</small>
                                </div>
                                <button type="submit" class="btn btn-primary" 
                                        <?php echo count($devices) >= MAX_DEVICES ? 'disabled' : ''; ?>>
                                    <i class="fas fa-plus me-2"></i>Add Device
                                </button>
                                <span class="badge bg-info ms-2">
                                    <?php echo count($devices); ?>/<?php echo MAX_DEVICES; ?> devices
                                </span>
                            </form>
                        </div>
                    </div>

                    <!-- Device List -->
                    <h6 class="mb-3">Existing Devices</h6>
                    <?php if (empty($devices)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No devices configured yet.
                        </div>
                    <?php else: ?>
                        <?php foreach ($devices as $device): ?>
                            <div class="device-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-snowflake me-2 text-primary"></i>
                                            <?php echo clean($device['name']); ?>
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            <?php echo clean($device['phone_number']); ?>
                                        </p>
                                        <span class="badge bg-<?php echo $device['status'] == 'ON' ? 'success' : 'secondary'; ?> mt-1">
                                            <?php echo $device['status']; ?>
                                        </span>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                                data-bs-target="#editDeviceModal<?php echo $device['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="deleteDevice(<?php echo $device['id']; ?>, '<?php echo addslashes($device['name']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        
                                        <!-- Hidden delete form -->
                                        <form method="POST" action="" id="delete-device-<?php echo $device['id']; ?>" style="display:none;">
                                            <input type="hidden" name="action" value="delete_device">
                                            <input type="hidden" name="device_id" value="<?php echo $device['id']; ?>">
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Device Modal -->
                            <div class="modal fade" id="editDeviceModal<?php echo $device['id']; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Device</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="edit_device">
                                                <input type="hidden" name="device_id" value="<?php echo $device['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Device Name</label>
                                                    <input type="text" name="device_name" class="form-control" 
                                                           value="<?php echo htmlspecialchars($device['name']); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Phone Number</label>
                                                    <input type="text" name="device_phone" class="form-control" 
                                                           value="<?php echo htmlspecialchars($device['phone_number']); ?>" 
                                                           pattern="09[0-9]{9}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- User Management -->
            <div class="col-lg-6">
                <div class="settings-section">
                    <h4><i class="fas fa-users me-2"></i>User Management</h4>
                    
                    <!-- Add User Form -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-3 text-muted">Add New User</h6>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="add_user">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" 
                                           placeholder="Enter username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" 
                                           placeholder="Enter password" minlength="6" required>
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>Add User
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- User List -->
                    <h6 class="mb-3">Existing Users</h6>
                    <?php if (empty($users)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No users found.
                        </div>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <div class="user-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            <?php echo clean($user['username']); ?>
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            Created: <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                                data-bs-target="#editUserModal<?php echo $user['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php if (count($users) > 1): ?>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo addslashes($user['username']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                        
                                        <!-- Hidden delete form -->
                                        <form method="POST" action="" id="delete-user-<?php echo $user['id']; ?>" style="display:none;">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit User Modal -->
                            <div class="modal fade" id="editUserModal<?php echo $user['id']; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="edit_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" name="username" class="form-control" 
                                                           value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">New Password (leave blank to keep current)</label>
                                                    <input type="password" name="password" class="form-control" 
                                                           placeholder="Enter new password" minlength="6">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
