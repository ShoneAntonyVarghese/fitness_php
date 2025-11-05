<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/goals.json';
$data = json_decode(file_get_contents('php://input'), true);

// Ensure the ID of the goal to delete is provided
if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Goal ID not provided.']);
    exit;
}

$goals = json_decode(file_get_contents($file_path), true) ?: [];

// Create a new array containing only the goals that DO NOT match the ID to be deleted
$updated_goals = array_values(array_filter($goals, function ($goal) use ($data) {
    return $goal['id'] !== $data['id'];
}));

// Check if a goal was actually removed
if (count($updated_goals) < count($goals)) {
    file_put_contents($file_path, json_encode($updated_goals, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['message' => 'Goal not found.']);
}
?>