# QuickPOS — Project Overview

## What is QuickPOS?
QuickPOS is a Point of Sale (POS) software landing page designed for retail stores, cafes, and small-to-medium businesses. It showcases how a unified POS platform helps businesses manage sales, inventory, customers, and analytics.

## Project Purpose
This project fulfills **Part A** of the CS4002 (Fundamentals of Software Project Management) semester assignment at FAST-NUCES, Chiniot-Faisalabad Campus.

## Scope
- **In Scope:** Responsive 6-section SaaS landing page, original SVG branding and POS dashboard mockup, PHP server-side contact form validation, thank-you page, automated CLI validation tests, and documentation.
- **Out of Scope:** Database storage, user authentication, payment gateways, real email delivery, and Jira/GitHub Actions workflows (reserved for later stages).

## Objectives
1. Deliver a clean, customized, responsive UI across desktop (`1280px`), tablet (`768px`), and mobile (`375px`) viewports.
2. Implement all six required landing page sections with working navigation and CTAs.
3. Build a secure, reusable PHP contact form validation and submission flow.

## Functional Requirements
- Sticky header with logo, 4 navigation links (`Home`, `Features`, `Pricing`, `Contact`), `Sign Up` CTA, and accessible mobile hamburger menu.
- Hero section with headline, subheading, `Get Started` and `Explore Features` CTAs, and an original POS dashboard SVG mockup.
- Features section with 4 cards: Inventory Management, Sales Analytics, Customer Management, and Easy Integrations.
- Pricing section with 3 illustrative plans: Basic (`$19/month`), Pro (`$49/month`, highlighted), and Enterprise (`$99/month`).
- Contact form with `Name`, `Email`, and `Message` fields submitting via `POST` to `process_contact.php`.
- Thank-you page (`thank-you.php`) confirming successful submission.

## Non-Functional Requirements
- Zero unintended horizontal scrolling across `375px`, `768px`, and `1280px`.
- Accessible keyboard navigation, `aria-expanded` / `aria-controls` attributes, and `htmlspecialchars()` output escaping.
- Clean separation of validation logic (`validation.php`) from presentation (`includes/contact-form.php`).
