<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$required_fields = ['atmid', 'component', 'subcomponent', 'ticket_id', 'current_status', 'dvr_status'];
$input = json_decode(file_get_contents("php://input"), true);

$missing = array_diff($required_fields, array_keys(isset($input) ? $input : []));

if (!empty($missing)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing fields: ' . implode(', ', $missing)
    ]);
    exit;
}

// Prepare POST data
$postData = [
    'atmid'          => $input['atmid'],
    'component'      => $input['component'],
    'subcomponent'   => $input['subcomponent'],
    'ticket_id'      => $input['ticket_id'],
    'current_status' => $input['current_status'],
    'dvr_status'     => $input['dvr_status']
];

$targetUrl = 'http://192.168.100.38:8080/dvr/api/ticket_tracker.php';

$ch = curl_init($targetUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Curl error: ' . $error
    ]);
    exit;
}

// Return API response
http_response_code($httpCode);
echo $response;
