<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/goals.json';
$data = json_decode(file_get_contents('php://input'), true);

// Ensure the goal text is not empty
if (!isset($data['text']) || empty(trim($data['text']))) {
    http_response_code(400);
    echo json_encode(['message' => 'Goal text cannot be empty.']);
    exit;
}

$goals = json_decode(file_get_contents($file_path), true) ?: [];

// Create the new goal object
$new_goal = [
    'id' => uniqid('goal_'),
    'text' => $data['text'],
    'completed' => false,
    'date' => date('Y-m-d') // Store the creation date
];

$goals[] = $new_goal;
file_put_contents($file_path, json_encode($goals, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success', 'id' => $new_goal['id']]);
?>