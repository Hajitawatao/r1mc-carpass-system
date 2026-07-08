<?php
/**
 * R1MC Management Information Services
 * Car Pass Record Management System
 * Database connection settings
 *
 * Default values match a fresh XAMPP/WAMP/MAMP install.
 * Edit these four values to match your local MySQL setup.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_pass_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('
        <div style="font-family: Arial, sans-serif; max-width:600px; margin:60px auto; padding:24px 28px; border:1px solid #f1c0c0; background:#fff5f5; border-radius:8px;">
            <h2 style="color:#c0392b; margin-top:0;">Database Connection Failed</h2>
            <p>Could not connect to MySQL: ' . htmlspecialchars($conn->connect_error) . '</p>
            <p>Check that:</p>
            <ul>
                <li>MySQL / Apache is running (e.g. in XAMPP Control Panel)</li>
                <li>The database <code>car_pass_db</code> has been imported from <code>database/car_pass_db.sql</code></li>
                <li>The credentials in <code>config.php</code> match your local MySQL setup</li>
            </ul>
        </div>
    ');
}

$conn->set_charset('utf8mb4');
