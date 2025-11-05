<?php
header('Content-Type: application/json');

$workouts_file = '../data/workouts.json';
$goal_file = '../data/goal.json';

// Get workouts
$workouts = [];
if (file_exists($workouts_file)) {
    $workouts_json = file_get_contents($workouts_file);
    $workouts = json_decode($workouts_json, true);
    if (!is_array($workouts))
        $workouts = [];
}

// Get goal
$goal = new stdClass(); // Use an empty object for JSON compatibility
if (file_exists($goal_file)) {
    $goal_json = file_get_contents($goal_file);
    $goal = json_decode($goal_json);
}

// Combine into a single response
$response = [
    'workouts' => $workouts,
    'goal' => $goal
];

echo json_encode($response, JSON_PRETTY_PRINT);
?>