<?php
$_GET['session_id'] = 12;
$_GET['limit'] = 3; // Get top 3 for testing
chdir('api');
require_once 'get_chart_data.php';
?>
