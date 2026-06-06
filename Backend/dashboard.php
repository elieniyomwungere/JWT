<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../Frontend/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Frontend/style.css">
    <title>DevPro WorkSpace</title>
</head>
<body>
    <h1>DevPro WorkSpace</h1>
    <h3>Welcome, User!</h3>
    <p>This is your dashboard. You can access your profile, settings, and other features here.</p>

    <button type="button" onclick="window.location.href='logout.php'">Logout</button>
</body>
</html>