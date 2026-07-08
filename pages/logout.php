<?php
/**
 * Logout Handler
 * Destroys user session and redirects to login page
 */

require_once '../includes/auth.php';

// Perform logout
logout();

// Redirect to login page with success message
header('Location: ../index.php?success=logout');
exit;
?>
