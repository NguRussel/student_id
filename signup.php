<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/Validator.php';
// NEW: Save signup form data into the signup table

$username = trim($_POST["username"] ?? "");
$matricule = trim($_POST["matricule"] ?? "");
$userPassword = trim($_POST["password"] ?? "");
$sex = trim($_POST["sex"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$level = trim($_POST["level"] ?? "");

$errors = Validator::validateSignup($_POST);
if (!empty($errors)) {
    header("Location: index.html?error=" . urlencode(implode(' ', $errors)));
    exit();
}

$conn = get_db_connection();

$safeUsername = mysqli_real_escape_string($conn, $username);
$safeMatricule = mysqli_real_escape_string($conn, $matricule);
$hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);
$safePassword = mysqli_real_escape_string($conn, $hashedPassword);
$safeSex = mysqli_real_escape_string($conn, $sex);
$safeEmail = mysqli_real_escape_string($conn, $email);
$safePhone = mysqli_real_escape_string($conn, $phone);
$safeLevel = mysqli_real_escape_string($conn, $level);

// NEW: Do not create another account with the same username
$check_sql = "SELECT id FROM signup WHERE username='$safeUsername' LIMIT 1";
$check_query = mysqli_query($conn, $check_sql);

if (!$check_query) {
    die("query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($check_query) > 0) {
    header("Location: index.html?error=Username%20already%20taken.");
    exit();
}

// NEW: Do not create another account with the same matricule
$matricule_check_sql = "SELECT id FROM signup WHERE matricule='$safeMatricule' LIMIT 1";
$matricule_check_query = mysqli_query($conn, $matricule_check_sql);

if (!$matricule_check_query) {
    die("query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($matricule_check_query) > 0) {
    header("Location: index.html?error=Matricule%20already%20registered.");
    exit();
}

$sql = "INSERT INTO signup (username, email, matricule, password, sex, phone, level)
        VALUES ('$safeUsername', '$safeEmail', '$safeMatricule', '$safePassword', '$safeSex', '$safePhone', '$safeLevel')";
$query = mysqli_query($conn, $sql);

if (!$query) {
    die("insert failed: " . mysqli_error($conn));
}

// NEW: Log the user in immediately after signup and send them to the dashboard
$_SESSION['username'] = $username;
header("Location: dashboard.php");
exit();
?>
