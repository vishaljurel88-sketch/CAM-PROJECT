<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Config
$uploadDir = '../uploads/';
$logFile = '../logs/captures.txt';

// Create directories
if (!file_exists($uploadDir)) mkdir($uploadDir, 0755, true);
if (!file_exists('../logs/')) mkdir('../logs/', 0755, true);

// Get JSON data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || !isset($data['image'])) {
    echo json_encode(['status' => 'error', 'message' => 'No image']);
    exit();
}

// Process image
$imageData = $data['image'];
if (strpos($imageData, ',') !== false) {
    $filteredData = substr($imageData, strpos($imageData, ",") + 1);
} else {
    $filteredData = $imageData;
}

$decodedData = base64_decode($filteredData);
if (!$decodedData) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    exit();
}

// Save file
$timestamp = date('Y-m-d_H-i-s');
$filename = 'capture_' . $timestamp . '_' . uniqid() . '.jpg';
$filepath = $uploadDir . $filename;

if (file_put_contents($filepath, $decodedData)) {
    // Log it
    $log = date('Y-m-d H:i:s') . " | IP: " . $_SERVER['REMOTE_ADDR'] . " | File: " . $filename . "\n";
    file_put_contents($logFile, $log, FILE_APPEND);
    
    echo json_encode(['status' => 'success', 'file' => $filename]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Save failed']);
}
?>