<?php
// Test save_option_values.php API

echo "Testing save_option_values API\n";
echo "================================\n\n";

// Test Case 1: Valid values
echo "Test 1: Valid values\n";
$validData = json_encode([
    'option_id' => 102,
    'values' => [
        ['criteria_id' => 5, 'value' => 8],     // RAM: 8 GB
        ['criteria_id' => 6, 'value' => 256],   // Storage: 256 GB
        ['criteria_id' => 7, 'value' => 5000],  // Battery: 5000 mAh
    ]
]);

$ch = curl_init('http://localhost:8000/dcchlp/backend/api/admin/save_option_values.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $validData);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
curl_close($ch);

echo "Response: $response\n\n";

// Test Case 2: Invalid values (out of range)
echo "Test 2: Invalid RAM value (out of range)\n";
$invalidData = json_encode([
    'option_id' => 102,
    'values' => [
        ['criteria_id' => 5, 'value' => 999],  // RAM: 999 GB (invalid!)
    ]
]);

$ch = curl_init('http://localhost:8000/dcchlp/backend/api/admin/save_option_values.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $invalidData);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
curl_close($ch);

echo "Response: $response\n\n";

// Test Case 3: Non-numeric value
echo "Test 3: Non-numeric value\n";
$nonNumericData = json_encode([
    'option_id' => 102,
    'values' => [
        ['criteria_id' => 5, 'value' => 'abc'],  // Non-numeric
    ]
]);

$ch = curl_init('http://localhost:8000/dcchlp/backend/api/admin/save_option_values.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $nonNumericData);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
curl_close($ch);

echo "Response: $response\n";
?>
