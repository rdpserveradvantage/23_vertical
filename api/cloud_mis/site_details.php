<?php
header('Content-Type: application/json');
error_reporting(1);

$params = [
    'engineer_user_id' => $_GET['engineer_user_id'] ? $_GET['engineer_user_id'] :  null,
    'type' => $_GET['type'] ? $_GET['type'] :  null,
    'page' => $_GET['page'] ? $_GET['page'] :  null,
    'limit' => $_GET['limit'] ? $_GET['limit'] :  null,
    'atmid' => $_GET['atmid'] ? $_GET['atmid'] :  null,
    'ip' => $_GET['ip'] ? $_GET['ip'] :  null,
    'aging' => $_GET['aging'] ? $_GET['aging'] :  null,
    'camera_number' => $_GET['camera_number'] ? $_GET['camera_number'] :  null,
    'dvrname_filter' => $_GET['dvrname_filter'] ? $_GET['dvrname_filter'] :  null
];

$params = array_filter($params, function($value) {
    return $value !== null;
});

// Convert to query string for GET request
$queryString = http_build_query($params);

$apiUrl = "http://192.168.100.38:8080/dvr/api/site_details.php?$queryString";

$ch = curl_init($apiUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30, 
    CURLOPT_CONNECTTIMEOUT => 5
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'cURL error: ' . curl_error($ch),
        'code' => curl_errno($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode([
        'status' => 'error',
        'message' => 'API returned HTTP code ' . $httpCode,
        'raw' => $response
    ]);
    exit;
}

$json = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid JSON response: ' . json_last_error_msg(),
        'raw' => $response
    ]);
    exit;
}

echo json_encode($json, JSON_PRETTY_PRINT);
