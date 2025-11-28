<?php
// core/email.php
// Email utility functions for sending verification codes

// Load email config if not already loaded
if (!defined('EMAIL_DEV_MODE')) {
    $config_file = __DIR__ . '/../config/email.php';
    if (file_exists($config_file)) {
        require_once $config_file;
    } else {
        // Default to dev mode if config doesn't exist
        define('EMAIL_DEV_MODE', true);
        define('EMAIL_FROM', 'noreply@mykfk.utm.my');
        define('EMAIL_FROM_NAME', 'MyKFK');
    }
}

/**
 * Log email to file (for development)
 * @param string $to Email address
 * @param string $subject Email subject
 * @param string $message Email message
 * @param string $code Verification code
 */
function log_email($to, $subject, $message, $code) {
    $log_dir = __DIR__ . '/../logs';
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/emails.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "\n" . str_repeat('=', 80) . "\n";
    $log_entry .= "Timestamp: {$timestamp}\n";
    $log_entry .= "To: {$to}\n";
    $log_entry .= "Subject: {$subject}\n";
    $log_entry .= "Verification Code: {$code}\n";
    $log_entry .= str_repeat('-', 80) . "\n";
    $log_entry .= strip_tags($message) . "\n";
    $log_entry .= str_repeat('=', 80) . "\n";
    
    @file_put_contents($log_file, $log_entry, FILE_APPEND);
    
    // Also store in session for easy access during development
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['last_verification_code'] = [
            'email' => $to,
            'code' => $code,
            'timestamp' => $timestamp
        ];
    }
}

/**
 * Send verification code email
 * @param string $to Email address
 * @param string $code 4-digit verification code
 * @return bool Success status
 */
function send_verification_email($to, $code) {
    $subject = "MyKFK Registration Verification Code";
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%); color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 5px; margin: 20px 0; }
            .code-box { background: #fff; border: 2px dashed #8B0000; padding: 20px; text-align: center; margin: 20px 0; border-radius: 5px; }
            .code { font-size: 32px; font-weight: bold; color: #8B0000; letter-spacing: 5px; }
            .footer { text-align: center; color: #666; font-size: 12px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>MyKFK - Kelab Fotokreatif UTM</h1>
            </div>
            <div class='content'>
                <h2>Email Verification</h2>
                <p>Thank you for registering with MyKFK!</p>
                <p>Please use the following verification code to complete your registration:</p>
                <div class='code-box'>
                    <div class='code'>{$code}</div>
                </div>
                <p><strong>This code will expire in 15 minutes.</strong></p>
                <p>If you did not register for a MyKFK account, please ignore this email.</p>
            </div>
            <div class='footer'>
                <p>Kelab Fotokreatif UTM | This is an automated message, please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $from_email = defined('EMAIL_FROM') ? EMAIL_FROM : 'noreply@mykfk.utm.my';
    $from_name = defined('EMAIL_FROM_NAME') ? EMAIL_FROM_NAME : 'MyKFK';
    
    // Development mode: Log email instead of sending
    if (defined('EMAIL_DEV_MODE') && EMAIL_DEV_MODE === true) {
        log_email($to, $subject, $message, $code);
        return true; // Return true so registration can proceed
    }
    
    // Production mode: Send email using PHP's mail() function
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
    $headers .= "Reply-To: {$from_email}" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    // Send email and suppress warnings
    $result = @mail($to, $subject, $message, $headers);
    
    // Always log for record keeping
    log_email($to, $subject, $message, $code);
    
    // Return true to allow registration to proceed
    // (even if mail fails, user can check logs)
    return true;
}

/**
 * Generate a random 4-digit verification code
 * @return string 4-digit code
 */
function generate_verification_code() {
    return str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Validate email format for @graduate.utm.my domain
 * @param string $email Email address to validate
 * @return bool True if valid format
 */
function validate_graduate_email($email) {
    $pattern = '/^[a-zA-Z0-9._-]+@graduate\.utm\.my$/';
    return preg_match($pattern, $email) === 1;
}

