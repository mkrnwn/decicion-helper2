<?php
// Test the API endpoint via HTTP
$url = 'http://localhost:8000/dcchlp/backend/api/calculate.php?session_id=19';

echo "Testing API via HTTP: $url\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURN TRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "CURL Error: $error\n";
} else {
    echo "HTTP Code: $httpCode\n";
    echo "Response:\n$response\n";
}
?>
