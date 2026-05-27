<?php
header('Content-Type: application/json');

$apiUrl = "http://192.168.100.38:8080/dvr/api/offline_sites.php";

$response = @file_get_contents($apiUrl);

if ($response === FALSE) {
    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch data from API"
    ]);
    exit;
}

$json = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON response",
        "raw" => $response
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "data" => $json
], JSON_PRETTY_PRINT);
?>