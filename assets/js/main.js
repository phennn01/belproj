/**
 * Main JavaScript File
 * Handles AJAX requests and UI interactions
 */

/**
 * Control device (Turn ON/OFF)
 * @param {number} deviceId - Device ID
 * @param {string} action - Action to perform (ON/OFF)
 */
function controlDevice(deviceId, action) {
    // Disable all control buttons
    const buttons = document.querySelectorAll('.btn-control');
    buttons.forEach(btn => {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    });

    // Send AJAX request
    fetch('../ajax/control_device.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `device_id=${deviceId}&action=${action}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // Reload page to update device status
                location.reload();
            });
        } else {
            // Show error message
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
            
            // Re-enable buttons
            buttons.forEach(btn => {
                btn.disabled = false;
                // Restore button text based on class
                if (btn.classList.contains('btn-success')) {
                    btn.innerHTML = '<i class="fas fa-power-off me-2"></i>Turn ON';
                } else {
                    btn.innerHTML = '<i class="fas fa-stop me-2"></i>Turn OFF';
                }
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Network Error',
            text: 'Failed to communicate with server'
        });
        
        // Re-enable buttons
        buttons.forEach(btn => {
            btn.disabled = false;
            if (btn.classList.contains('btn-success')) {
                btn.innerHTML = '<i class="fas fa-power-off me-2"></i>Turn ON';
            } else {
                btn.innerHTML = '<i class="fas fa-stop me-2"></i>Turn OFF';
            }
        });
    });
}

/**
 * Filter logs based on form inputs
 */
function filterLogs() {
    const deviceId = document.getElementById('filter_device')?.value || '';
    const userId = document.getElementById('filter_user')?.value || '';
    const dateFrom = document.getElementById('date_from')?.value || '';
    const dateTo = document.getElementById('date_to')?.value || '';
    const search = document.getElementById('search')?.value || '';
    const page = 1; // Reset to first page on new filter

    // Build query string
    const params = new URLSearchParams({
        device_id: deviceId,
        user_id: userId,
        date_from: dateFrom,
        date_to: dateTo,
        search: search,
        page: page
    });

    // Show loading indicator
    const tableBody = document.getElementById('logs-table-body');
    if (tableBody) {
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    }

    // Send AJAX request
    fetch(`../ajax/get_logs.php?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateLogsTable(data.logs);
                updatePagination(data.page, data.total_pages);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Failed to load logs'
            });
        });
}

/**
 * Update logs table with new data
 * @param {Array} logs - Array of log entries
 */
function updateLogsTable(logs) {
    const tableBody = document.getElementById('logs-table-body');
    
    if (!tableBody) return;
    
    if (logs.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No logs found</td></tr>';
        return;
    }
    
    let html = '';
    logs.forEach(log => {
        const actionBadge = log.action === 'ON' 
            ? '<span class="badge bg-success">ON</span>' 
            : '<span class="badge bg-danger">OFF</span>';
        
        html += `
            <tr>
                <td>${log.id}</td>
                <td>${escapeHtml(log.username)}</td>
                <td>${escapeHtml(log.device_name)}</td>
                <td>${actionBadge}</td>
                <td>${formatDateTime(log.timestamp)}</td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
}

/**
 * Update pagination controls
 * @param {number} currentPage - Current page number
 * @param {number} totalPages - Total number of pages
 */
function updatePagination(currentPage, totalPages) {
    const paginationEl = document.getElementById('pagination-info');
    if (paginationEl) {
        paginationEl.textContent = `Page ${currentPage} of ${totalPages}`;
    }
    
    // Update prev/next buttons
    const prevBtn = document.getElementById('prev-page');
    const nextBtn = document.getElementById('next-page');
    
    if (prevBtn) {
        prevBtn.disabled = currentPage <= 1;
    }
    
    if (nextBtn) {
        nextBtn.disabled = currentPage >= totalPages;
    }
}

/**
 * Export logs to CSV
 */
function exportLogs() {
    const deviceId = document.getElementById('filter_device')?.value || '';
    const userId = document.getElementById('filter_user')?.value || '';
    const dateFrom = document.getElementById('date_from')?.value || '';
    const dateTo = document.getElementById('date_to')?.value || '';
    const search = document.getElementById('search')?.value || '';

    // Build query string
    const params = new URLSearchParams({
        device_id: deviceId,
        user_id: userId,
        date_from: dateFrom,
        date_to: dateTo,
        search: search
    });

    // Redirect to export endpoint
    window.location.href = `../ajax/export_logs.php?${params.toString()}`;
}

/**
 * Delete device with confirmation
 * @param {number} deviceId - Device ID
 * @param {string} deviceName - Device name
 */
function deleteDevice(deviceId, deviceName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Delete device "${deviceName}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit delete form
            document.getElementById(`delete-device-${deviceId}`).submit();
        }
    });
}

/**
 * Delete user with confirmation
 * @param {number} userId - User ID
 * @param {string} username - Username
 */
function deleteUser(userId, username) {
    Swal.fire({
        title: 'Are you sure?',
        text: `Delete user "${username}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit delete form
            document.getElementById(`delete-user-${userId}`).submit();
        }
    });
}

/**
 * Validate phone number format
 * @param {string} phone - Phone number
 * @returns {boolean} True if valid
 */
function validatePhoneNumber(phone) {
    // Philippine mobile format: 09XXXXXXXXX
    const pattern = /^09[0-9]{9}$/;
    return pattern.test(phone);
}

/**
 * Escape HTML to prevent XSS
 * @param {string} text - Text to escape
 * @returns {string} Escaped text
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Format datetime for display
 * @param {string} datetime - Datetime string
 * @returns {string} Formatted datetime
 */
function formatDateTime(datetime) {
    const date = new Date(datetime);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
}

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
