<?php
session_start();
// NEW: Only logged-in users can delete their own history records
if (!isset($_SESSION['username'])) {
    echo "not_logged_in";
    exit();
}

$recordId = trim($_POST['id'] ?? '');
$loggedInUser = $_SESSION['username'];

if ($recordId === '') {
    echo "missing_id";
    exit();
}

require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, (int) DB_PORT);

if ($conn->connect_error) {
    echo "connection_failed";
    exit();
}

$safeRecordId = (int)$recordId;
$safeUsername = $conn->real_escape_string($loggedInUser);

// NEW: Delete only the selected record that belongs to the logged-in user
$sql = "DELETE FROM students_info WHERE id = $safeRecordId AND username = '$safeUsername' LIMIT 1";

if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    echo "delete_failed";
}

$conn->close();
?>
