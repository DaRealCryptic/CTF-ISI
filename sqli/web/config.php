<?php
// config.php - database connection (no output, no closing tag)

// DB credentials
$DB_HOST = 'db';
$DB_NAME = 'ctf';
$DB_USER = 'ctfuser';
$DB_PASS = 'ctfpass';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    // throw error without printing anything before headers
    error_log("DB connect error: " . $conn->connect_error);
    // you may want to stop execution; use header-safe error handling
    http_response_code(500);
    exit;
}

