# QuickPOS — Local Setup Guide (Windows 10)

## 1. Install XAMPP
1. Download XAMPP for Windows from the official Apache Friends website.
2. Run the installer and include **Apache** and **PHP**.

## 2. Place Project Files
Ensure the project folder is located at:
```text
C:\xampp\htdocs\QuickPOS
```

## 3. Start Apache
1. Open **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Confirm Apache shows a green status indicator.

## 4. Open in Browser
1. Open your web browser (Chrome, Edge, or Firefox).
2. Visit:
   `http://localhost/QuickPOS/`

## 5. Run PHP Syntax Checks
Open PowerShell or Command Prompt in `C:\xampp\htdocs\QuickPOS` and run:
```bash
php -l index.php
php -l process_contact.php
php -l validation.php
php -l thank-you.php
php -l includes/header.php
php -l includes/footer.php
php -l includes/contact-form.php
php -l tests/validation_test.php
```

## 6. Run Automated Validation Tests
```bash
php tests/validation_test.php
```
All 5 tests should output `[PASS]` and exit with status `0`.
