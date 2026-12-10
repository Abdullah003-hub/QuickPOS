# QuickPOS — Task 3: PHP Contact Form & Server-Side Validation Testing

## Files Involved
- `includes/contact-form.php` — HTML contact form (`method="POST"`, `action="process_contact.php"`), CSRF token, session-based error summary, field-level error messages, and `htmlspecialchars()` output escaping.
- `validation.php` — Reusable `validateContactForm(array $data): array` function that trims inputs, checks required fields (`name`, `email`, `message`), and validates `email` with `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- `process_contact.php` — Accepts `POST` requests only (returns HTTP `405` otherwise), runs `validateContactForm($_POST)`, stores errors/old values in `$_SESSION` and redirects to `index.php#contact` on failure, or redirects to `thank-you.php` on success.
- `thank-you.php` — Displays the submission confirmation message (`"Thank You for Contacting QuickPOS!"` and `"Your message has been submitted successfully."`).
- `tests/validation_test.php` — Automated PHP CLI test script for `validateContactForm()`.

## How to Run Locally Using XAMPP (Windows 10)
1. Ensure the `QuickPOS` folder is placed at `C:\xampp\htdocs\QuickPOS`.
2. Open **XAMPP Control Panel** and click **Start** next to **Apache**.
3. Open a web browser and visit: `http://localhost/QuickPOS/#contact`.
4. To run the automated CLI validation tests, open PowerShell in `C:\xampp\htdocs\QuickPOS` and run:
   ```powershell
   php tests/validation_test.php
   ```

## Test Cases & Expected Results

### Test Case 1: Empty Form Submission
- **Input:** `name = ""`, `email = ""`, `message = ""`
- **Expected Result:**
  - Server-side validation fails.
  - User is redirected back to `index.php#contact`.
  - Clear error messages are displayed for Full Name, Email Address, and Message.

### Test Case 2: Invalid Email Submission
- **Input:** `name = "Abdullah Ahmad"`, `email = "invalid-email-address"`, `message = "Please share pricing details."`
- **Expected Result:**
  - `filter_var($email, FILTER_VALIDATE_EMAIL)` returns `false`.
  - User is redirected back to `index.php#contact`.
  - An understandable email format error message is displayed while preserving the valid `name` and `message` inputs.

### Test Case 3: Valid Form Submission
- **Input:** `name = "Abdullah Ahmad"`, `email = "abdullah@example.com"`, `message = "Interested in the Pro plan for our store."`
- **Expected Result:**
  - Server-side validation succeeds.
  - User is redirected to `thank-you.php`.
  - `thank-you.php` displays `"Thank You for Contacting QuickPOS!"` and `"Your message has been submitted successfully."`.

## Explanation of Server-Side Validation
Client-side HTML5 attributes (`required`, `type="email"`) can be bypassed by users or disabled in browsers. Server-side validation in `validation.php` runs on the PHP server after the `POST` request arrives, ensuring that:
- Whitespace-only or empty fields are rejected after `trim()`.
- Email addresses are strictly validated using PHP's built-in `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- All user-entered values and error messages are escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` before rendering in HTML to prevent Cross-Site Scripting (XSS).
