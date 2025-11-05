<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/goals.json';
$data = json_decode(file_get_contents('php://input'), true);

// Ensure the ID and the new completion status are sent
if (!isset($data['id'], $data['completed'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Missing goal ID or completion status.']);
    exit;
}

$goals = json_decode(file_get_contents($file_path), true) ?: [];
$found = false;

// Loop through the goals to find the one with the matching ID
foreach ($goals as &$goal) { // Note the '&' to modify the array directly
    if ($goal['id'] === $data['id']) {
        $goal['completed'] = (bool) $data['completed'];
        $found = true;
        break; // Stop the loop once found
    }
}

if ($found) {
    file_put_contents($file_path, json_encode($goals, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['message' => 'Goal not found.']);
}
?>