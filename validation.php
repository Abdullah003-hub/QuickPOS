<?php
/**
 * Reusable server-side validation for the QuickPOS contact form.
 *
 * @param array $data Submitted form data (e.g., $_POST).
 * @return array{
 *     valid: bool,
 *     errors: array<string, string>,
 *     values: array{name: string, email: string, message: string}
 * }
 */
function validateContactForm(array $data): array
{
    $name = isset($data['name']) && is_string($data['name']) ? trim($data['name']) : '';
    $email = isset($data['email']) && is_string($data['email']) ? trim($data['email']) : '';
    $message = isset($data['message']) && is_string($data['message']) ? trim($data['message']) : '';

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Please enter your full name.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address (for example, name@example.com).';
    }

    if ($message === '') {
        $errors['message'] = 'Please enter a message telling us how we can help you.';
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'values' => [
            'name' => $name,
            'email' => $email,
            'message' => $message,
        ],
    ];
}
