# XAMPP Email Setup Guide

## Step 1: Find Your php.ini File

In XAMPP, you have two template files:
- `php.ini-development` (for development)
- `php.ini-production` (for production)

**You need to use one of these as your active `php.ini` file.**

### Check which one is active:

1. Create a test file: `test_phpinfo.php` in your `htdocs` folder:
   ```php
   <?php phpinfo(); ?>
   ```

2. Open in browser: `http://localhost/test_phpinfo.php`

3. Look for "Loaded Configuration File" - this shows the exact path to your active php.ini

### If you don't have a php.ini file:

1. Go to: `C:\xampp\php\`
2. Copy one of the templates:
   - For development: Copy `php.ini-development` and rename to `php.ini`
   - For production: Copy `php.ini-production` and rename to `php.ini`

## Step 2: Configure Email in php.ini

Open your active `php.ini` file (usually at `C:\xampp\php\php.ini`)

### Find the `[mail function]` section (around line 700-800):

Look for:
```ini
[mail function]
```

### Update it to:

```ini
[mail function]
; For Windows only
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = your-email@gmail.com
sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"
```

**Replace `your-email@gmail.com` with your actual Gmail address**

## Step 3: Configure sendmail.ini

1. Go to: `C:\xampp\sendmail\`
2. Open `sendmail.ini` in a text editor
3. Update it:

```ini
[sendmail]

; For Gmail
smtp_server=smtp.gmail.com
smtp_port=587
error_logfile=error.log
debug_logfile=debug.log
auth_username=your-email@gmail.com
auth_password=your-app-password
force_sender=your-email@gmail.com
```

**Important:**
- Replace `your-email@gmail.com` with your Gmail address
- Replace `your-app-password` with a Gmail App Password (NOT your regular password)

## Step 4: Get Gmail App Password

1. Go to your Google Account: https://myaccount.google.com/
2. Click **Security** (left sidebar)
3. Under "Signing in to Google", enable **2-Step Verification** (if not already enabled)
4. After enabling 2-Step Verification, go back to Security
5. Click **App passwords** (under "Signing in to Google")
6. Select app: **Mail**
7. Select device: **Windows Computer** (or Other)
8. Click **Generate**
9. Copy the 16-character password (no spaces)
10. Use this password in `sendmail.ini` as `auth_password`

## Step 5: Restart Apache

1. Open XAMPP Control Panel
2. Stop Apache
3. Start Apache again

## Step 6: Test Email

### Option A: Test via PHP script

Create `test_email.php` in your `htdocs` folder:

```php
<?php
$to = "your-test-email@gmail.com"; // Your email to test
$subject = "Test Email from XAMPP";
$message = "This is a test email from your XAMPP server.";
$headers = "From: admin@restaurant.com\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Email failed to send. Check error logs.";
}
?>
```

Visit: `http://localhost/test_email.php`

### Option B: Test via your reservation system

1. Make a test reservation
2. Check the email inbox
3. Check spam folder if not received

## Troubleshooting

### Email not sending?

1. **Check error logs:**
   - `C:\xampp\php\logs\php_error_log`
   - `C:\xampp\sendmail\error.log`
   - `C:\xampp\sendmail\debug.log`

2. **Verify php.ini settings:**
   - Make sure `SMTP` and `smtp_port` are set correctly
   - Make sure `sendmail_from` matches your Gmail

3. **Verify sendmail.ini:**
   - Check `auth_username` and `auth_password` are correct
   - Make sure you're using App Password, not regular password

4. **Check firewall:**
   - Windows Firewall might block outgoing connections
   - Temporarily disable to test

5. **Test connection:**
   ```php
   <?php
   $connection = @fsockopen('smtp.gmail.com', 587, $errno, $errstr, 30);
   if ($connection) {
       echo "Connection successful!";
       fclose($connection);
   } else {
       echo "Connection failed: $errstr ($errno)";
   }
   ?>
   ```

### Alternative: Use PHPMailer (More Reliable)

If `mail()` doesn't work, use PHPMailer:

1. Download PHPMailer: https://github.com/PHPMailer/PHPMailer
2. Extract to `C:\xampp\htdocs\all_html\vendor\PHPMailer\`
3. Update `config/email.php` to use PHPMailer instead

## Quick Reference

**php.ini location:** `C:\xampp\php\php.ini`
**sendmail.ini location:** `C:\xampp\sendmail\sendmail.ini`
**Error logs:** `C:\xampp\php\logs\php_error_log`

## After Setup

Once email is working:
1. Test reservation confirmation email
2. Set up cron job for reminders (see EMAIL_SETUP_INSTRUCTIONS.md)
3. Monitor error logs for any issues

