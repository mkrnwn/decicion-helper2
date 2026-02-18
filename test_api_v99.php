<?php
$url = "http://localhost/dcchlp/backend/api/submit_feedback.php";
$data = array("user_id" => 1, "message" => "Test from API debug script");
$options = array(
    'http' => array(
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data)
    )
);
$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);
echo "RESPONSE: " . $result;
?>
