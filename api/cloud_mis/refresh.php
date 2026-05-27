<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$apiUrl = 'http://192.168.100.38:8080/dvr/refresh.php';

if (!isset($_GET['ip']) || empty($_GET['ip'])) {
    http_response_code(400);
    echo json_encode(['error' => 'IP address is required']);
    exit;
}

$params = http_build_query($_GET);
$response = file_get_contents($apiUrl . '?' . $params);

echo $response;
