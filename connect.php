<?php
session_start();
require_once __DIR__ . '/config.php';

$uMATRICULE = trim($_POST["matricule"] ?? "");
$uPASSWORD = trim($_POST["password"] ?? "");

$conn = get_db_connection();

// NEW: Check if the matricule exists in the signup table before allowing login
$safeMatricule = mysqli_real_escape_string($conn, $uMATRICULE);
$signup_check_sql = "SELECT username, matricule, password FROM `signup` WHERE matricule='$safeMatricule' LIMIT 1";
$signup_check_query = mysqli_query($conn, $signup_check_sql);

if (!$signup_check_query) {
    die("signup check failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($signup_check_query) === 0) {
    header("Location: login.html?error=Account%20not%20found.%20Please%20sign%20up%20first.");
    exit();
}

// NEW: Verify the password saved during signup before allowing access
$signup_user = mysqli_fetch_assoc($signup_check_query);

if (!password_verify($uPASSWORD, $signup_user['password'])) {
    header("Location: login.html?error=Incorrect%20matricule%20or%20password.");
    exit();
}

// NEW: Save the username and matricule in the PHP session only after login is confirmed
$uNAME = $signup_user['username'];
$_SESSION['username'] = $uNAME;
$_SESSION['matricule'] = $signup_user['matricule'];

// NEW: Login is complete because the account exists in signup and the password is correct
header("Location: dashboard.php");
exit();
?>
