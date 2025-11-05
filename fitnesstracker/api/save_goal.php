<?php
header('Content-Type: application/json');

$file_path = '../data/goal.json';
$json_data = file_get_contents('php://input');
$goal = json_decode($json_data);

// Basic validation
if (!$goal || !isset($goal->count)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid goal data.']);
    exit;
}

file_put_contents($file_path, json_encode($goal, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success']);
?>