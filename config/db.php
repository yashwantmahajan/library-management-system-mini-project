<?php
// ============================================================
// Database Configuration
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');
define('FINE_PER_DAY', 5);      // Fine in ₹ per overdue day
define('LOAN_DAYS', 14);         // Default loan period in days

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:Inter,sans-serif;color:#ff4d6d;padding:40px;text-align:center;">
        <h2>⚠️ Database Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Make sure XAMPP MySQL is running and you have imported <b>database/library_db.sql</b></p>
    </div>');
}
$conn->set_charset('utf8mb4');
?>
