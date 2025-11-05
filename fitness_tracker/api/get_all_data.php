<?php
// Show all errors for debugging purposes
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set the correct header for JSON output
header('Content-Type: application/json');
// Prevent the browser from caching the response, ensuring fresh data is always sent
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

$workouts_file = '../data/workouts.json';
$goals_file = '../data/goals.json';

// Create the data directory and files if they don't exist to prevent errors on first run
if (!is_dir('../data')) {
    mkdir('../data', 0777, true);
}
if (!file_exists($workouts_file)) {
    file_put_contents($workouts_file, '[]');
}
if (!file_exists($goals_file)) {
    file_put_contents($goals_file, '[]');
}

// Read the contents of the files. If a file is empty or corrupt, default to an empty array.
$workouts = json_decode(file_get_contents($workouts_file), true) ?: [];
$goals = json_decode(file_get_contents($goals_file), true) ?: [];

// Send both workouts and goals together in a single JSON object
echo json_encode(['workouts' => $workouts, 'goals' => $goals]);
?>