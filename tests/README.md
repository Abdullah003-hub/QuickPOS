# QuickPOS Automated Validation Tests

This directory contains automated CLI tests for the server-side contact form validation logic in `validation.php`.

## Test Cases

1. **Test 1 — Empty Name**: Verifies that submitting an empty `name` with valid `email` and `message` fails validation and returns a `name` error.
2. **Test 2 — Invalid Email**: Verifies that submitting a malformed `email` fails `FILTER_VALIDATE_EMAIL` and returns an `email` error.
3. **Test 3 — Empty Message**: Verifies that submitting an empty `message` fails validation and returns a `message` error.
4. **Test 4 — Valid Submission**: Verifies that valid `name`, `email`, and `message` inputs (including surrounding whitespace) pass validation.
5. **Test 5 — Whitespace-Only Input**: Verifies that whitespace-only strings are trimmed and rejected.

## How to Run

From the `QuickPOS` project root directory, run:

```bash
php tests/validation_test.php
```

The script exits with code `0` if all tests pass, or `1` if any test fails.
