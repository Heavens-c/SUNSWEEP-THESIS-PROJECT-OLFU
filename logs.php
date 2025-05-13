<?php
require 'firebase.php';
include 'header.php';
include 'sidebar.php';

$logs = $database->getReference('robot_logs')->getValue() ?? [];
$logs = array_reverse($logs); // Most recent first
?>
<div class="col-md-10 p-4">
    <h4>📁 Robot Activity Logs</h4>
    <?php if (empty($logs)): ?>
        <div class="alert alert-warning">No logs found in Firebase.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mt-3">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Status</th>
                        <th>Location</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i = 1; foreach ($logs as $entry): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <span class="badge bg-<?= $entry['status'] === 'STUCK' ? 'danger' : ($entry['status'] === 'OK' ? 'success' : 'warning') ?>">
                                <?= htmlspecialchars($entry['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($entry['location']) ?></td>
                        <td><?= htmlspecialchars($entry['timestamp']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
