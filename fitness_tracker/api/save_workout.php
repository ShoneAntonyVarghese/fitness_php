<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/workouts.json';
// Get the JSON data sent from the browser's fetch request
$data = json_decode(file_get_contents('php://input'), true);

// Server-side validation to ensure all required fields are present
if (!isset($data['type'], $data['duration'], $data['date'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Invalid workout data provided.']);
    exit;
}

$workouts = json_decode(file_get_contents($file_path), true) ?: [];

// Create a new workout object with a unique ID and default 'completed' status
$new_workout = [
    'id' => uniqid('workout_'),
    'type' => $data['type'],
    'duration' => (int) $data['duration'],
    'date' => $data['date'],
    'completed' => false
];

// Add the new workout to the existing array
$workouts[] = $new_workout;
// Save the entire updated array back to the JSON file
file_put_contents($file_path, json_encode($workouts, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success', 'id' => $new_workout['id']]);
?>