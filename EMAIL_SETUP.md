# How to Configure Email Reminders (Gmail App Password)

Since you are using a personal Gmail account to send emails from your code, Google requires a secure **App Password** instead of your regular login password. This is a security feature to prevent unauthorized apps from accessing your main account.

## Step 1: Enable 2-Step Verification
**Note:** You cannot create an App Password unless 2-Step Verification is enabled on your Google Account.

1.  Go to your [Google Account](https://myaccount.google.com/).
2.  On the left navigation panel, click **Security**.
3.  Under "How you sign in to Google", verify that **2-Step Verification** is turned **ON**.
    *   If it is OFF, click it and follow the prompts to enable it (usually involves adding your phone number).

## Step 2: Generate an App Password
1.  Go back to the **Security** page.
2.  In the search bar at the top of the screen (or under "How you sign in to Google"), search for **"App passwords"**.
    *   *Note: If you don't see this option, 2-Step Verification might not be fully active yet.*
3.  Click on **App passwords**. You may be asked to sign in again.
4.  **Create a new app password:**
    *   **App name:** Type a name like "Restaurant Website" or "Localhost".
    *   Click **Create**.
5.  **Copy the Password:**
    *   Google will generate a 16-character password in a yellow bar (it looks like `xxxx xxxx xxxx xxxx`).
    *   **Copy this password.** You will not be able to see it again after you close the window.

## Step 3: Update Your Code
1.  Open the file inside your project folder: `restaurant/config/email.php`.
2.  Find the lines inside the `sendEmail` function (around line 43):

    ```php
    $mail->Username   = 'your_real_email@gmail.com';
    $mail->Password   = 'your_app_password'; 
    ```

3.  **Replace the placeholders:**
    *   Replace `'your_real_email@gmail.com'` with your actual Gmail address (e.g., `john.doe@gmail.com`).
    *   Replace `'your_app_password'` with the 16-character code you just copied. **Keep the spaces or remove them—either usually works, but removing spaces is safer.** (e.g., `'xxxxxxxxxxxxxxxx'`).

4.  **Save the file.**

## Testing
Once saved, go to your **Employee Panel**, find a reservation, and click **"Send Reminder"**. 
*   If successful, you will see a success alert.
*   If it fails, check `php_error_log` or ensure your internet connection allows connecting to `smtp.gmail.com` on port `587`.
