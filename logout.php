<?php
session_start();

session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging out...</title>
</head>
<body>
    <script>
        // NEW: Clear browser-saved user data, then return to login
        localStorage.removeItem('username');
        localStorage.removeItem('history');
        window.location.href = 'login.html';
    </script>
</body>
</html>
