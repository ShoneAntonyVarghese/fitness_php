<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

$file_path = '../data/workouts.json';
$data = json_decode(file_get_contents('php://input'), true);

// Ensure the ID of the workout to delete is provided
if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Workout ID not provided.']);
    exit;
}

$workouts = json_decode(file_get_contents($file_path), true) ?: [];

// Create a new array containing only the workouts that DO NOT match the ID to be deleted
$updated_workouts = array_values(array_filter($workouts, function ($workout) use ($data) {
    return $workout['id'] !== $data['id'];
}));

// Check if a workout was actually removed
if (count($updated_workouts) < count($workouts)) {
    file_put_contents($file_path, json_encode($updated_workouts, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success']);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['message' => 'Workout not found.']);
}
?>