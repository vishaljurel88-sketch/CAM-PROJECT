<?php
header('Content-Type: application/json');

$logFile = '../logs/visitors.txt';
if (!file_exists('../logs/')) mkdir('../logs/', 0755, true);

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$data = [
    'time' => date('Y-m-d H:i:s'),
    'ip' => $ip,
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
    'name' => $_POST['name'] ?? 'Unknown',
    'screen' => $_POST['screen'] ?? 'Unknown',
    'referer' => $_POST['ref'] ?? 'Direct'
];

$log = json_encode($data) . "\n";
file_put_contents($logFile, $log, FILE_APPEND);

echo json_encode(['tracked' => true]);
?>