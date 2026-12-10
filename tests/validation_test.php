<?php
/**
 * Automated CLI tests for QuickPOS contact form validation.
 * Run with: php tests/validation_test.php
 */

require_once __DIR__ . '/../validation.php';

$tests = [
    [
        'name' => 'Test 1: Empty name with valid email and message should fail',
        'input' => [
            'name' => '',
            'email' => 'student@nu.edu.pk',
            'message' => 'I would like to know more about QuickPOS.',
        ],
        'expected_valid' => false,
        'expected_error_key' => 'name',
    ],
    [
        'name' => 'Test 2: Invalid email format with valid name and message should fail',
        'input' => [
            'name' => 'Abdullah Ahmad',
            'email' => 'invalid-email-address',
            'message' => 'Please share pricing details.',
        ],
        'expected_valid' => false,
        'expected_error_key' => 'email',
    ],
    [
        'name' => 'Test 3: Empty message with valid name and email should fail',
        'input' => [
            'name' => 'Hammad Yousaf',
            'email' => 'hammad@example.com',
            'message' => '',
        ],
        'expected_valid' => false,
        'expected_error_key' => 'message',
    ],
    [
        'name' => 'Test 4: Valid name, email, and message should succeed',
        'input' => [
            'name' => '  Abdullah Ahmad  ',
            'email' => '  abdullah@example.com  ',
            'message' => '  Interested in the Pro plan for our store.  ',
        ],
        'expected_valid' => true,
        'expected_error_key' => null,
    ],
    [
        'name' => 'Test 5: Whitespace-only inputs should fail for all fields',
        'input' => [
            'name' => '   ',
            'email' => '   ',
            'message' => " \t\n ",
        ],
        'expected_valid' => false,
        'expected_error_key' => 'name',
    ],
];

$passed = 0;
$failed = 0;

foreach ($tests as $test) {
    $result = validateContactForm($test['input']);
    $isMatch = ($result['valid'] === $test['expected_valid']);

    if ($test['expected_error_key'] !== null) {
        $isMatch = $isMatch && isset($result['errors'][$test['expected_error_key']]);
    }

    if ($isMatch) {
        echo "[PASS] {$test['name']}\n";
        $passed++;
    } else {
        echo "[FAIL] {$test['name']}\n";
        echo "       Result: " . json_encode($result) . "\n";
        $failed++;
    }
}

echo "\nSummary: {$passed} passed, {$failed} failed.\n";

exit($failed > 0 ? 1 : 0);
