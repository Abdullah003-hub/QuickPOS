# QuickPOS — Point of Sale Software Landing Page

## Project Overview
QuickPOS is a modern SaaS landing page for a Point of Sale (POS) software platform. It presents the product's core value proposition, key features, transparent pricing plans, and a functional PHP-backed contact form with server-side validation.

## Academic Information
- **University:** FAST-NUCES, Chiniot-Faisalabad Campus
- **Course:** CS4002 — Fundamentals of Software Project Management
- **Project:** QuickPOS (Part A — Website Development)
- **Group ID:** Not confirmed yet

## Group Members
1. **Abdullah Ahmad** — 22F-8779
2. **Hammad Yousaf** — 22F-3877

## Technologies Used
- **HTML5** — Semantic page structure and accessible form markup
- **CSS3** — Custom properties, Flexbox, CSS Grid, and responsive media queries
- **JavaScript** — Mobile hamburger navigation toggle and smooth scrolling
- **PHP** — Modular includes, server-side form validation, session flash messages, and POST-Redirect-GET flow
- **SVG** — Original vector logo, favicon, and POS dashboard mockup

## Folder Structure
```text
QuickPOS/
├── index.php
├── process_contact.php
├── validation.php
├── thank-you.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── contact-form.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── responsive.css
│   ├── js/
│   │   └── script.js
│   └── images/
│       ├── quickpos-logo.svg
│       ├── pos-dashboard.svg
│       └── favicon.svg
├── tests/
│   ├── validation_test.php
│   └── README.md
├── docs/
│   ├── project-overview.md
│   ├── design-documentation.md
│   ├── local-setup.md
│   └── evidence-checklist.md
└── README.md
```

## XAMPP & PHP Requirements
- **OS:** Windows 10
- **Server:** XAMPP (Apache)
- **PHP:** PHP 8.x (tested on PHP 8.5.13)

## How to Run Locally
1. Install XAMPP and ensure the `QuickPOS` folder is placed inside `C:\xampp\htdocs\QuickPOS`.
2. Open the XAMPP Control Panel and start **Apache**.
3. Open a web browser and visit: `http://localhost/QuickPOS/`

For detailed instructions, see `docs/local-setup.md`.

## Contact Form Functionality & PHP Validation
- The contact form in `includes/contact-form.php` submits via `POST` to `process_contact.php`.
- `process_contact.php` rejects non-POST requests with HTTP `405 Method Not Allowed`.
- `validation.php` defines `validateContactForm(array $data): array`, which trims inputs, checks that `name`, `email`, and `message` are non-empty, and validates `email` with `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- On validation failure, errors and previous inputs are stored in `$_SESSION` and the user is redirected back to `index.php#contact`.
- On success, the user is redirected to `thank-you.php`.

## How to Execute Automated Tests
Run the PHP CLI validation test suite from the project root:
```bash
php tests/validation_test.php
```

## Known Limitations
- No database persistence is implemented (per Part A scope).
- No real email delivery is performed; form submission simulates success and redirects to `thank-you.php`.
- Pricing plans and dashboard statistics are illustrative academic content.
- Social media links in the footer are clearly labeled placeholders.
