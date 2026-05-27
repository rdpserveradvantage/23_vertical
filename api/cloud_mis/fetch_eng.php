<?php
header('Content-Type: application/json');

// Get engineer_user_id from request
$engineer_user_id = isset($_REQUEST['engineer_user_id']) ? $_REQUEST['engineer_user_id'] : null;

if (!$engineer_user_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'engineer_user_id is required'
    ]);
    exit;
}

// API URL
$apiUrl = "http://192.168.100.38:8080/dvr/api/eng_api.php";

// Initialize cURL
$ch = curl_init($apiUrl);

// Set cURL options to send POST request
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'engineer_user_id' => $engineer_user_id
]);

// Execute the request
$response = curl_exec($ch);

// Handle cURL error
if (curl_errno($ch)) {
    echo json_encode([
        'success' => false,
        'message' => 'cURL error: ' . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

// Decode and validate JSON
$json = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON from API',
        'raw' => $response
    ]);
    exit;
}

// Success response
echo json_encode([
    'success' => true,
    'data' => $json
], JSON_PRETTY_PRINT);
