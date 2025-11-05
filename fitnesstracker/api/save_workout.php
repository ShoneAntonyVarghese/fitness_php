<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

$file_path = '../data/workouts.json';

$json_data = file_get_contents('php://input');
$updated_workout = json_decode($json_data, true);

if (!isset($updated_workout['id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Workout ID is required for an update.']);
    exit;
}

$workouts = [];
if (file_exists($file_path)) {
    $workouts_json = file_get_contents($file_path);
    $workouts = json_decode($workouts_json, true);
    if (!is_array($workouts))
        $workouts = [];
}

$workout_found = false;
foreach ($workouts as $index => $workout) {
    if ($workout['id'] === $updated_workout['id']) {
        // Replace the old workout data with the new data
        $workouts[$index] = $updated_workout;
        $workout_found = true;
        break;
    }
}

if (!$workout_found) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Workout to update not found.']);
    exit;
}

if (file_put_contents($file_path, json_encode($workouts, JSON_PRETTY_PRINT)) === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not save updated workout. Check file permissions.']);
    exit;
}

echo json_encode(['status' => 'success', 'message' => 'Workout updated.']);
?>