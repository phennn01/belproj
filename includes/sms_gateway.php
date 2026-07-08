<?php
/**
 * SMS Gateway Module
 * Handles SMS sending through GSM modem
 * 
 * IMPORTANT: This module requires a GSM modem connected via serial/USB port
 * For testing without hardware, the sendSMS function will simulate sending
 */

require_once 'config.php';

/**
 * Send SMS message through GSM modem
 * @param string $phoneNumber Recipient phone number
 * @param string $message SMS message content
 * @return array ['success' => bool, 'message' => string]
 */
function sendSMS($phoneNumber, $message) {
    try {
        // TESTING MODE: Simulate SMS sending without actual hardware
        // Comment out this block and uncomment the real implementation below when GSM modem is connected
        
        error_log("SMS SIMULATION: Sending '$message' to $phoneNumber");
        sleep(1); // Simulate delay
        return [
            'success' => true,
            'message' => 'SMS sent successfully (simulated)',
            'provider' => 'GSM Modem (Test Mode)'
        ];
        
        /* 
        // REAL IMPLEMENTATION: Uncomment this section when GSM modem is ready
        
        $port = GSM_PORT;
        
        // For Windows: Initialize COM port
        exec("mode $port BAUD=" . GSM_BAUD_RATE . " PARITY=N DATA=8 STOP=1");
        
        // Open serial port
        $handle = fopen($port . ":", "r+");
        
        if (!$handle) {
            throw new Exception("Failed to open GSM modem port $port");
        }
        
        // Set stream blocking mode
        stream_set_blocking($handle, false);
        
        // Send AT commands
        fwrite($handle, "AT\r");
        usleep(100000); // 100ms delay
        
        // Set SMS text mode
        fwrite($handle, "AT+CMGF=1\r");
        usleep(100000);
        
        // Set phone number
        fwrite($handle, "AT+CMGS=\"$phoneNumber\"\r");
        usleep(100000);
        
        // Send message
        fwrite($handle, $message);
        usleep(100000);
        
        // Send Ctrl+Z (ASCII 26) to send SMS
        fwrite($handle, chr(26));
        usleep(500000); // Wait 500ms for sending
        
        // Close connection
        fclose($handle);
        
        return [
            'success' => true,
            'message' => 'SMS sent successfully',
            'provider' => 'GSM Modem'
        ];
        */
        
    } catch (Exception $e) {
        error_log("SMS sending failed: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Failed to send SMS: ' . $e->getMessage(),
            'provider' => 'GSM Modem'
        ];
    }
}

/**
 * Format device command
 * @param string $action Action to perform (ON/OFF)
 * @return string Formatted command
 */
function formatDeviceCommand($action) {
    // Simple uppercase format
    return strtoupper($action);
}

/**
 * Test GSM modem connection
 * @return array ['success' => bool, 'message' => string]
 */
function testGsmModem() {
    try {
        $port = GSM_PORT;
        
        // Try to open the port
        $handle = @fopen($port . ":", "r+");
        
        if (!$handle) {
            return [
                'success' => false,
                'message' => "Cannot open port $port. Check if GSM modem is connected."
            ];
        }
        
        // Send AT command
        fwrite($handle, "AT\r");
        usleep(100000);
        
        // Read response
        $response = fread($handle, 128);
        fclose($handle);
        
        if (strpos($response, 'OK') !== false) {
            return [
                'success' => true,
                'message' => 'GSM modem is connected and responding'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'GSM modem not responding correctly'
            ];
        }
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error testing GSM modem: ' . $e->getMessage()
        ];
    }
}
?>
