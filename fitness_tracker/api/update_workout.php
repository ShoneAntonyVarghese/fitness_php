<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/workouts.json';
$data = json_decode(file_get_contents('php://input'), true);

// Ensure the ID and the new completion status are sent
if (!isset($data['id'], $data['completed'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Missing workout ID or completion status.']);
    exit;
}

$workouts = json_decode(file_get_contents($file_path), true) ?: [];
$found = false;

// Loop through the workouts to find the one with the matching ID
foreach ($workouts as &$workout) { // Note the '&' which allows us to modify the array directly
    if ($workout['id'] === $data['id']) {
        $workout['completed'] = (bool) $data['completed'];
        // When a workout is marked as complete, update its date to today's date
        if ($workout['completed']) {
            $workout['date'] = date('Y-m-d');
        }
        $found = true;
        break; // Stop the loop once found
    }
}

if ($found) {
    file_put_contents($file_path, json_encode($workouts, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['message' => 'Workout not found.']);
}
?>