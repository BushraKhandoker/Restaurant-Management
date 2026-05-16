# Email Setup Instructions

## Overview
The email system has been implemented to send:
1. **Confirmation emails** when a reservation is created
2. **Reminder emails** the day before a reservation

## How It Works

### 1. Email Configuration
Edit `config/email.php` and update:
- `RESTAURANT_EMAIL`: Your restaurant's email address
- `RESTAURANT_NAME`: Your restaurant's name

### 2. PHP mail() Function
The system uses PHP's built-in `mail()` function, which works if:
- Your server has sendmail or an SMTP server configured
- XAMPP on Windows: Requires additional setup (see below)

### 3. Setting Up Email on XAMPP (Windows)

#### Option A: Use PHPMailer (Recommended for Production)
1. Download PHPMailer: `composer require phpmailer/phpmailer`
2. Update `config/email.php` to use PHPMailer with SMTP

#### Option B: Configure XAMPP with SMTP
1. Edit `php.ini` (usually in `C:\xampp\php\php.ini`)
2. Find `[mail function]` section
3. Configure:
   ```ini
   [mail function]
   SMTP = smtp.gmail.com
   smtp_port = 587
   sendmail_from = your-email@gmail.com
   sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"
   ```

4. Edit `C:\xampp\sendmail\sendmail.ini`:
   ```ini
   [sendmail]
   smtp_server=smtp.gmail.com
   smtp_port=587
   auth_username=your-email@gmail.com
   auth_password=your-app-password
   ```

**Note:** For Gmail, you need to:
- Enable 2-factor authentication
- Generate an "App Password" (not your regular password)

#### Option C: Use a Cron Service (Easiest for Testing)
Use a free service like:
- cron-job.org
- EasyCron
- SetCronJob

Set it to call: `http://your-domain.com/cron/send_reservation_reminders.php` daily at 9 AM

### 4. Setting Up Cron Job for Reminders

#### On Linux/Mac:
```bash
# Edit crontab
crontab -e

# Add this line (runs daily at 9 AM)
0 9 * * * /usr/bin/php /path/to/your/project/cron/send_reservation_reminders.php
```

#### On Windows:
1. Open Task Scheduler
2. Create Basic Task
3. Set trigger: Daily at 9:00 AM
4. Action: Start a program
5. Program: `C:\xampp\php\php.exe`
6. Arguments: `C:\xampp\htdocs\all_html\cron\send_reservation_reminders.php`

#### Using Web-Based Cron Service:
1. Sign up at cron-job.org (or similar)
2. Create new cron job
3. URL: `http://your-domain.com/cron/send_reservation_reminders.php`
4. Schedule: Daily at 9:00 AM
5. Save

### 5. Testing Email Functionality

#### Test Confirmation Email:
1. Make a reservation through the website
2. Check the email inbox
3. Check PHP error logs if email doesn't arrive

#### Test Reminder Email:
1. Create a reservation for tomorrow
2. Run the cron script manually:
   ```bash
   php cron/send_reservation_reminders.php
   ```
   Or visit in browser:
   ```
   http://localhost/all_html/cron/send_reservation_reminders.php
   ```
3. Check email inbox

### 6. Troubleshooting

#### Emails Not Sending:
1. Check PHP error logs: `C:\xampp\php\logs\php_error_log`
2. Verify SMTP settings in `php.ini`
3. Test with a simple PHP mail script
4. Check spam folder
5. Verify email address is correct

#### Cron Job Not Running:
1. Check cron service is active (Linux/Mac)
2. Verify file permissions (should be executable)
3. Check cron logs
4. Test script manually first

### 7. Production Recommendations

For production, consider:
1. **PHPMailer with SMTP**: More reliable than mail()
2. **Email Service**: SendGrid, Mailgun, or AWS SES
3. **Queue System**: For handling large volumes
4. **Email Templates**: Professional HTML templates
5. **Error Handling**: Log failed emails for retry

## Files Created/Modified

1. **config/email.php** - Email configuration and functions
2. **api/create_reservation.php** - Now sends confirmation email
3. **cron/send_reservation_reminders.php** - Cron job for reminders
4. **api/get_reservation_reminders.php** - API for dashboard reminders
5. **index.php** & **index.html** - Added reminder display in dashboard

## Current Status

✅ Confirmation emails sent when reservation is created
✅ Reminder emails sent day before reservation
✅ Reminders displayed in user dashboard
⏳ Cron job needs to be set up (instructions above)

## Next Steps

1. Configure email settings in `config/email.php`
2. Set up cron job for daily reminders
3. Test email functionality
4. Monitor email delivery
5. Consider upgrading to PHPMailer for production

