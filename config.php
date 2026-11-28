<?php
// ====================================================================
// COMPLETE AND CORRECT config.php FILE (with robust language check)
// ====================================================================

// Step 1: Database Connection
$DB_HOST = 'localhost';
$DB_USER = 'root'; // Or your specific user
$DB_PASS = '';     // Or your specific password
$DB_NAME = 'ecommerce_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Step 2: Start Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Step 3: Language Handling (NEW ROBUST LOGIC)
$allowed_langs = ['en', 'kh']; // Define which languages are allowed

// Handle language change from the URL
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    // Redirect to clean the URL from the ?lang=... part
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Check if a session language is set and if it's a valid one.
// If it's not set, or if it's an invalid value (like 'km'), reset it to the default.
if (!isset($_SESSION['lang']) || !in_array($_SESSION['lang'], $allowed_langs)) {
    $_SESSION['lang'] = 'en'; // Default to English
}

// Now we are GUARANTEED that $_SESSION['lang'] is either 'en' or 'kh'.
require_once __DIR__ . '/lang/' . $_SESSION['lang'] . '.php';


// Step 4: Security Check (for admin pages)
// This function will be called only inside the admin folder files.
function require_admin_login() {
    if (!isset($_SESSION['admin_loggedin'])) {
        header("Location: ../login.php");
        exit();
    }
}
?>