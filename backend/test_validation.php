<?php
require_once 'utils/OptionValueValidator.php';

echo "Testing OptionValueValidator\n";
echo "============================\n\n";

// Test cases
$tests = [
    // Valid cases
    ['name' => 'RAM (GB)', 'value' => 8, 'is_benefit' => 1, 'expected' => true],
    ['name' => 'Harga (Juta)', 'value' => 15, 'is_benefit' => 0, 'expected' => true],
    ['name' => 'Battery (mAh)', 'value' => 5000, 'is_benefit' => 1, 'expected' => true],
    
    // Invalid cases
    ['name' => 'RAM (GB)', 'value' => 'abc', 'is_benefit' => 1, 'expected' => false], // Non-numeric
    ['name' => 'Harga (Juta)', 'value' => 0, 'is_benefit' => 0, 'expected' => false], // Zero cost
    ['name' => 'RAM (GB)', 'value' => -5, 'is_benefit' => 1, 'expected' => false], // Negative
    ['name' => 'RAM (GB)', 'value' => 999, 'is_benefit' => 1, 'expected' => false], // Out of range
    ['name' => 'Battery (mAh)', 'value' => 100, 'is_benefit' => 1, 'expected' => false], // Too small
];

foreach ($tests as $idx => $test) {
    $result = OptionValueValidator::validate($test['name'], $test['value'], $test['is_benefit']);
    $status = ($result['valid'] === $test['expected']) ? '✓ PASS' : '✗ FAIL';
    
    echo "Test #{$idx}: {$status}\n";
    echo "  Criteria: {$test['name']}\n";
    echo "  Value: {$test['value']}\n";
    echo "  Valid: " . ($result['valid'] ? 'Yes' : 'No') . "\n";
    if (!$result['valid']) {
        echo "  Error: {$result['error']}\n";
    }
    echo "\n";
}
?>
