# SUNSWEEP Web Dashboard & Robot Configuration System

This PHP-based web interface is designed to manage the SUNSWEEP smart robot for biodegradable waste collection.

## 🔧 Core Features:
- Dashboard with live robot status and GPS map using Leaflet.js
- Logs page displaying historical robot activity (Firebase)
- Settings for:
  - Email and SMS alert recipients
  - Robot operational parameters (battery thresholds, auto-retry, etc.)
  - ML features for intelligent filtering
- ML Trainer (php-ml based) that reads logs and predicts robot status
- Firebase Realtime Database integration

## 📁 Project File Highlights:
- `dashboard.php`: Shows robot status + Leaflet map
- `logs.php`: Table of past status logs
- `settings.php`: Config interface (email, thresholds, ML toggles)
- `ml_trainer.php`: PHP-based ML trainer using `php-ml/php-ml`
- `firebase.php`: Handles Firebase authentication
- `header.php`, `footer.php`, `sidebar.php`: Shared layout files

## ⚙️ Firebase Setup:
- Firebase Realtime DB URL and credentials should be stored in `firebase_key.json`
- Do NOT upload this key to GitHub or share it publicly

## 📦 Installation Steps:
1. Clone repo
2. Place your `firebase_key.json` file in project root
3. Run:
   composer install
4. Access `dashboard.php` via localhost or your server

## 🔐 Security Note:
Make sure `.gitignore` excludes:
- `firebase_key.json`
- `/vendor`
- `.env` (if used)

This system is modular and ready to connect to an ESP32-CAM and Arduino Uno R4 WiFi via Firebase for automation and alerting.
