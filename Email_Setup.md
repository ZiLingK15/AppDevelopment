# Email Setup Guide - Send Real Emails

This guide will help you configure the system to send real verification emails.

## Current Setup

The system now uses PHP's basic `mail()` function, which is simpler and doesn't require SMTP authentication setup. 

**Note:** For production, you may want to configure SMTP authentication later. For now, this simple setup will work if your server has mail configured.

## Basic Configuration

1. Open `config/email.php`
2. Set `EMAIL_DEV_MODE` to `false` to send real emails
3. Update the `EMAIL_FROM` address if needed

That's it! The system will use PHP's `mail()` function to send emails.

## For Production (Later)

When you're ready to add SMTP authentication, you can:
1. Use a library like PHPMailer
2. Configure SMTP settings
3. Add authentication credentials

For now, the simple mail() function will work for testing.

---

## Advanced Setup (For Future - SMTP with Authentication)

### Quick Setup for Gmail (When Needed)

### Step 1: Enable 2-Step Verification
1. Go to your Google Account: https://myaccount.google.com/
2. Click **Security** in the left sidebar
3. Under "Signing in to Google", enable **2-Step Verification** if not already enabled

### Step 2: Generate App Password
1. Still in Security settings, click **2-Step Verification**
2. Scroll down and click **App passwords**
3. Select **Mail** as the app and **Other (Custom name)** as device
4. Enter "MyKFK" as the custom name
5. Click **Generate**
6. Copy the 16-character password (you'll need this)

### Step 3: Configure config/email.php
Open `config/email.php` and update these lines:

```php
// Set to false to send real emails
define('EMAIL_DEV_MODE', false);

// Enable SMTP
define('EMAIL_SMTP_ENABLED', true);

// Your Gmail settings
define('EMAIL_SMTP_HOST', 'smtp.gmail.com');
define('EMAIL_SMTP_PORT', 587);
define('EMAIL_SMTP_USER', 'your-email@gmail.com'); // Your Gmail address
define('EMAIL_SMTP_PASS', 'xxxx xxxx xxxx xxxx'); // The 16-character app password from Step 2
define('EMAIL_SMTP_SECURE', 'tls');
define('EMAIL_SMTP_AUTH', true);
```

**Important:** Use the App Password (16 characters with spaces), NOT your regular Gmail password!

## Other Email Providers

### Outlook/Hotmail
```php
define('EMAIL_SMTP_HOST', 'smtp-mail.outlook.com');
define('EMAIL_SMTP_PORT', 587);
define('EMAIL_SMTP_SECURE', 'tls');
```

### Yahoo Mail
```php
define('EMAIL_SMTP_HOST', 'smtp.mail.yahoo.com');
define('EMAIL_SMTP_PORT', 587);
define('EMAIL_SMTP_SECURE', 'tls');
```

### Custom SMTP Server
Configure according to your email provider's SMTP settings:
- **Host**: Your SMTP server address
- **Port**: Usually 587 (TLS) or 465 (SSL)
- **Secure**: 'tls' for port 587, 'ssl' for port 465
- **User**: Your email address or username
- **Pass**: Your email password or app-specific password

## Testing

1. Update `config/email.php` with your SMTP settings
2. Set `EMAIL_DEV_MODE` to `false`
3. Try registering a new account
4. Check the recipient's inbox (and spam folder)
5. Check `logs/emails.log` for any errors

## Troubleshooting

### "Authentication failed"
- Make sure you're using an App Password (for Gmail), not your regular password
- Verify 2-Step Verification is enabled
- Check that username and password are correct

### "Connection failed"
- Check your internet connection
- Verify SMTP host and port are correct
- Check firewall settings
- Try different port (587 for TLS, 465 for SSL)

### Emails going to spam
- Make sure "From" email matches your SMTP account
- Add SPF/DKIM records to your domain (for custom domains)
- Ask users to mark emails as "Not Spam"

### Still not working?
- Check `logs/emails.log` for detailed error messages
- Enable error logging in PHP to see detailed SMTP responses
- Try using a different email provider for testing

## Security Notes

- Never commit `config/email.php` with real passwords to version control
- Use App Passwords instead of regular passwords when possible
- Consider using environment variables for sensitive credentials in production

