<?php
header('Content-Type: application/json');

$file_path = '../data/workouts.json';

$json_data = file_get_contents('php://input');
$data_to_delete = json_decode($json_data, true);

if (!isset($data_to_delete['id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Workout ID not provided.']);
    exit;
}

$id_to_delete = $data_to_delete['id'];
$workouts = [];

if (file_exists($file_path)) {
    $workouts_json = file_get_contents($file_path);
    $workouts = json_decode($workouts_json, true);

    // Filter out the workout with the matching ID
    $updated_workouts = array_filter($workouts, function ($workout) use ($id_to_delete) {
        return $workout['id'] !== $id_to_delete;
    });

    // Re-index the array to prevent it from becoming an object on json_encode
    $updated_workouts = array_values($updated_workouts);

    file_put_contents($file_path, json_encode($updated_workouts, JSON_PRETTY_PRINT));

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'success', 'message' => 'Workout file not found, nothing to delete.']);
}
?>