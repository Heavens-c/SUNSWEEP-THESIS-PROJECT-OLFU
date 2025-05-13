<?php
require 'firebase.php';
include 'header.php';
include 'sidebar.php';

$data = $database->getReference('robot_status/robot001')->getValue();
$status = $data['status'] ?? 'No data';
$location = $data['location'] ?? '0,0';
$timestamp = $data['timestamp'] ?? 'Unknown';
$coords = explode(',', $location);
?>
<div class="col-md-10 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🤖 Robot Dashboard</h4>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Robot Status</h5>
                    <p><strong>Status:</strong> <span class="badge bg-<?= $status === 'STUCK' ? 'danger' : ($status === 'OK' ? 'success' : 'warning') ?>"><?= htmlspecialchars($status) ?></span></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($location) ?></p>
                    <p><strong>Last Update:</strong> <?= htmlspecialchars($timestamp) ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div id="map" style="height: 350px; border-radius: 10px;"></div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
    let map = L.map('map').setView([<?= $coords[0] ?>, <?= $coords[1] ?>], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);
    L.marker([<?= $coords[0] ?>, <?= $coords[1] ?>])
        .addTo(map)
        .bindPopup("Status: <?= $status ?>")
        .openPopup();
</script>
<?php include 'footer.php'; ?>
