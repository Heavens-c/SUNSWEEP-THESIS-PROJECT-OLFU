<?php
require 'vendor/autoload.php';
require 'firebase.php';

use Phpml\Classification\KNearestNeighbors;

// Fetch logs from Firebase
$logs = $database->getReference('robot_logs')->getValue();
$data = [];
$labels = [];

foreach ($logs as $log) {
    if (!isset($log['location'], $log['status'])) continue;
    $coords = explode(',', $log['location']);
    if (count($coords) != 2) continue;

    $lat = floatval(trim($coords[0]));
    $lng = floatval(trim($coords[1]));
    $data[] = [$lat, $lng];
    $labels[] = $log['status'];
}

// Train model
$classifier = new KNearestNeighbors();
$classifier->train($data, $labels);

// Example input for prediction (replace with real-time values)
$prediction = $classifier->predict([14.5995, 120.9842]);
echo "🧠 Predicted robot status at 14.5995,120.9842: $prediction\n";

// Optional: Update Firebase config suggestion
$database->getReference('settings/last_prediction')->set([
    'location' => '14.5995,120.9842',
    'predicted_status' => $prediction,
    'timestamp' => date('Y-m-d H:i:s')
]);
