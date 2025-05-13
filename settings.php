<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'firebase.php';
include 'header.php';
include 'sidebar.php';

$configRef = $database->getReference('settings/config');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $config = [
        'battery_threshold' => (int) $_POST['battery_threshold'],
        'stuck_timeout' => (int) $_POST['stuck_timeout'],
        'auto_return' => isset($_POST['auto_return']),
        'auto_retry' => isset($_POST['auto_retry']),
        'enable_email' => isset($_POST['enable_email']),
        'enable_sms' => isset($_POST['enable_sms']),
        'summary_time' => $_POST['summary_time'],
        'accepted_keywords' => trim($_POST['accepted_keywords']),
        'map_interval' => (int) $_POST['map_interval']
    ];
    $configRef->set($config);
    $success = "✅ Configuration updated!";
}

$config = $configRef->getValue() ?? [];
?>
<div class="col-md-10 p-4">
    <form method="post" class="card p-4 shadow-sm mx-auto" style="max-width: 900px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">⚙️ Robot Operation Settings</h5>
            <button type="submit" class="btn btn-primary btn-sm">💾 Save Settings</button>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <h6>Alert Triggers</h6>
        <div class="mb-2">
            <label>Battery Threshold (%)</label>
            <input type="number" name="battery_threshold" class="form-control" value="<?= $config['battery_threshold'] ?? 30 ?>" min="1" max="100">
        </div>
        <div class="mb-2">
            <label>Stuck Timeout (minutes)</label>
            <input type="number" name="stuck_timeout" class="form-control" value="<?= $config['stuck_timeout'] ?? 5 ?>" min="1">
        </div>

        <hr>
        <h6>Robot Behavior</h6>
        <div class="form-check">
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="auto_return" id="auto_return" <?= !empty($config['auto_return']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="auto_return">Auto Return if Bin is Full</label>
        </div></div>
        <div class="form-check form-switch mb-2">
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="auto_retry" id="auto_retry" <?= !empty($config['auto_retry']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="auto_retry">Auto Retry if Stuck</label>
        </div>

        <hr>
        <h6>Notification Preferences</h6>
        <div class="form-check">
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="enable_email" id="enable_email" <?= !empty($config['enable_email']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="enable_email">Enable Email Alerts</label>
        </div></div>
        <div class="form-check form-switch mb-2">
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="enable_sms" id="enable_sms" <?= !empty($config['enable_sms']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="enable_sms">Enable SMS Alerts</label>
        </div>
        <div class="mb-2">
            <label>Daily Summary Time (24h)</label>
            <input type="time" name="summary_time" class="form-control" value="<?= $config['summary_time'] ?? '18:00' ?>">
        </div>

        <hr>
        <h6>Waste & Map Behavior</h6>
        <div class="mb-2">
            <label>Accepted Waste Keywords</label>
            <textarea name="accepted_keywords" class="form-control" rows="3"><?= htmlspecialchars($config['accepted_keywords'] ?? '') ?></textarea>
        </div>
        <div class="mb-2">
            <label>Map Update Interval (seconds)</label>
            <input type="number" name="map_interval" class="form-control" value="<?= $config['map_interval'] ?? 60 ?>" min="10">
        </div>
    
        <hr>
        <h6 class="text-muted">🧠 Experimental ML Features (Developer Use Only)</h6>
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="ml_filter_enabled" id="ml_filter_enabled" <?= !empty($config['ml_filter_enabled']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="ml_filter_enabled">Enable ML Filtering (only pick biodegradable)</label>
        </div>
        <div class="mb-2">
            <label>ML Confidence Threshold (%)</label>
            <input type="number" name="ml_confidence_threshold" class="form-control" value="<?= $config['ml_confidence_threshold'] ?? 85 ?>" min="50" max="100">
        </div>
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="ml_training_mode" id="ml_training_mode" <?= !empty($config['ml_training_mode']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="ml_training_mode">Enable ML Training Mode (store labeled data)</label>
        </div>
    </form>
</div>
<?php include 'footer.php'; ?>
