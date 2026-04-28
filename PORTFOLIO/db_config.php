<?php
/**
 * db_config.php — Database Connection File
  
 * This file uses mysqli_connect() to establish a connection between
 * PHP and our MySQL database. We define the four required parameters:
 * host, username, password, and database name.
  
 * Every other PHP file will include this file using require_once so
 * they all share the same $conn variable without reconnecting each time.
 * If the connection fails, the script stops immediately and shows an error.
 */

// ── Connection Parameters ──────────────────────────────────────────────────
define('DB_HOST', 'localhost');   // XAMPP runs MySQL on localhost
define('DB_USER', 'root');        // Default XAMPP MySQL username
define('DB_PASS', '');            // Default XAMPP MySQL password is empty
define('DB_NAME', 'my_database'); // The database 

// ── Establish Connection ───────────────────────────────────────────────────
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ── Error Handling ─────────────────────────────────────────────────────────
if (!$conn) {
    // die() stops the script and shows the error message.
    // mysqli_connect_error() returns the exact MySQL error text.
    die('<div style="font-family:sans-serif;background:#1a1a2e;color:#ff6b6b;padding:2rem;text-align:center;">
            <h2>⚠ Database Connection Failed</h2>
            <p>' . mysqli_connect_error() . '</p>
            <p>Make sure XAMPP is running and the database <strong>my_database</strong> exists.</p>
         </div>');
}

// ── Character Encoding ─────────────────────────────────────────────────────
// Forces UTF-8 so special characters display correctly.
mysqli_set_charset($conn, 'utf8mb4');
?>
