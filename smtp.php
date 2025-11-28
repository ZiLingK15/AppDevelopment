<?php
// core/smtp.php
// Simple SMTP email sender using native PHP

/**
 * Send email via SMTP
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $message Email body (HTML)
 * @param string $from_email Sender email
 * @param string $from_name Sender name
 * @return array ['success' => bool, 'error' => string]
 */
function send_smtp_email($to, $subject, $message, $from_email, $from_name) {
    if (!defined('EMAIL_SMTP_ENABLED') || !EMAIL_SMTP_ENABLED) {
        return ['success' => false, 'error' => 'SMTP is not enabled'];
    }
    
    $host = defined('EMAIL_SMTP_HOST') ? EMAIL_SMTP_HOST : 'smtp.gmail.com';
    $port = defined('EMAIL_SMTP_PORT') ? EMAIL_SMTP_PORT : 587;
    $user = defined('EMAIL_SMTP_USER') ? EMAIL_SMTP_USER : '';
    $pass = defined('EMAIL_SMTP_PASS') ? EMAIL_SMTP_PASS : '';
    $secure = defined('EMAIL_SMTP_SECURE') ? EMAIL_SMTP_SECURE : 'tls';
    $auth = defined('EMAIL_SMTP_AUTH') ? EMAIL_SMTP_AUTH : true;
    
    if (empty($user) || empty($pass)) {
        return ['success' => false, 'error' => 'SMTP credentials not configured'];
    }
    
    try {
        // Create socket connection
        $socket = @fsockopen(
            ($secure === 'ssl' ? 'ssl://' : '') . $host,
            $port,
            $errno,
            $errstr,
            30
        );
        
        if (!$socket) {
            return ['success' => false, 'error' => "Failed to connect: $errstr ($errno)"];
        }
        
        // Read server greeting
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '220') {
            fclose($socket);
            return ['success' => false, 'error' => "Server error: $response"];
        }
        
        // Send EHLO
        fputs($socket, "EHLO $host\r\n");
        $response = '';
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        
        // Start TLS if required
        if ($secure === 'tls' && strpos($response, 'STARTTLS') !== false) {
            fputs($socket, "STARTTLS\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) !== '220') {
                fclose($socket);
                return ['success' => false, 'error' => "STARTTLS failed: $response"];
            }
            
            // Enable crypto
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            
            // Send EHLO again after TLS
            fputs($socket, "EHLO $host\r\n");
            while ($line = fgets($socket, 515)) {
                if (substr($line, 3, 1) === ' ') break;
            }
        }
        
        // Authenticate if required
        if ($auth) {
            // AUTH LOGIN
            fputs($socket, "AUTH LOGIN\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) !== '334') {
                fclose($socket);
                return ['success' => false, 'error' => "AUTH LOGIN failed: $response"];
            }
            
            // Send username (base64 encoded)
            fputs($socket, base64_encode($user) . "\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) !== '334') {
                fclose($socket);
                return ['success' => false, 'error' => "Username rejected: $response"];
            }
            
            // Send password (base64 encoded)
            fputs($socket, base64_encode($pass) . "\r\n");
            $response = fgets($socket, 515);
            if (substr($response, 0, 3) !== '235') {
                fclose($socket);
                return ['success' => false, 'error' => "Authentication failed: $response"];
            }
        }
        
        // MAIL FROM
        fputs($socket, "MAIL FROM: <$from_email>\r\n");
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '250') {
            fclose($socket);
            return ['success' => false, 'error' => "MAIL FROM failed: $response"];
        }
        
        // RCPT TO
        fputs($socket, "RCPT TO: <$to>\r\n");
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '250') {
            fclose($socket);
            return ['success' => false, 'error' => "RCPT TO failed: $response"];
        }
        
        // DATA
        fputs($socket, "DATA\r\n");
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '354') {
            fclose($socket);
            return ['success' => false, 'error' => "DATA command failed: $response"];
        }
        
        // Email headers and body
        $headers = "From: $from_name <$from_email>\r\n";
        $headers .= "To: <$to>\r\n";
        $headers .= "Subject: $subject\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Date: " . date('r') . "\r\n";
        
        fputs($socket, $headers . "\r\n" . $message . "\r\n.\r\n");
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) !== '250') {
            fclose($socket);
            return ['success' => false, 'error' => "Message send failed: $response"];
        }
        
        // QUIT
        fputs($socket, "QUIT\r\n");
        fclose($socket);
        
        return ['success' => true, 'error' => ''];
        
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

